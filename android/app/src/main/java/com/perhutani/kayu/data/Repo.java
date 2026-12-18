package com.perhutani.kayu.data;

import android.content.Context;
import android.content.SharedPreferences;
import android.net.Uri;
import android.os.Build;
import android.os.Handler;
import android.os.Looper;

import com.perhutani.kayu.core.AlamatServer;
import com.perhutani.kayu.core.Kayu;
import com.perhutani.kayu.core.Rekap;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.util.ArrayList;
import java.util.List;
import java.util.concurrent.ExecutorService;
import java.util.concurrent.Executors;

/** Satu-satunya pintu ke web service. Semua hasil dikembalikan di thread tampilan. */
public final class Repo {
    /** Tepat satu yang terisi: data bila berhasil, gagal bila tidak. */
    public interface Hasil<T> { void selesai(T data, Gagal gagal); }

    public static final class Halaman {
        public final List<Kayu> data = new ArrayList<>();
        public int nomor, terakhir, total;
    }

    private interface Baca<T> { T dari(JSONObject j) throws JSONException; }

    private static Repo satu;

    private final SharedPreferences pref;
    private final ExecutorService latar = Executors.newFixedThreadPool(2);
    private final Handler utama = new Handler(Looper.getMainLooper());
    private List<String> jenis;

    private Repo(Context c) { pref = c.getSharedPreferences("perhutani", Context.MODE_PRIVATE); }

    public static synchronized Repo get(Context c) {
        if (satu == null) satu = new Repo(c.getApplicationContext());
        return satu;
    }

    // ------------------------------------------------------------------ server dan sesi
    /** Emulator menjangkau laptop lewat 10.0.2.2; di HP pengguna mengisi alamat IP laptop. */
    public String alamatServer() { return pref.getString("alamat", emulator() ? "10.0.2.2:8000" : ""); }

    /** Token hanya berlaku di server asalnya, jadi ikut dihapus. */
    public void setAlamatServer(String a) {
        pref.edit().putString("alamat", a.trim()).remove("token").apply();
        jenis = null;
    }

    public boolean sudahMasuk() { return pref.contains("token"); }

    public String nama() { return pref.getString("nama", ""); }

    public void hapusSesi() { pref.edit().remove("token").remove("nama").apply(); }

    private static boolean emulator() {
        return Build.FINGERPRINT.contains("generic") || Build.FINGERPRINT.contains("emulator")
                || Build.HARDWARE.contains("ranchu") || Build.HARDWARE.contains("goldfish");
    }

    public void masuk(String email, String sandi, Hasil<Void> h) {
        kirim("POST", "/login", objek("email", email, "password", sandi), this::simpanSesi, h);
    }

    public void daftar(String nama, String email, String sandi, String ulangi, Hasil<Void> h) {
        kirim("POST", "/daftar", objek("name", nama, "email", email, "password", sandi, "password_confirmation", ulangi),
                this::simpanSesi, h);
    }

    private Void simpanSesi(JSONObject j) throws JSONException {
        pref.edit().putString("token", j.getString("token"))
                .putString("nama", j.getJSONObject("user").getString("name")).apply();
        return null;
    }

    /** Sesi di HP selalu dihapus, walau server sedang tidak terjangkau. */
    public void keluar(Hasil<Void> h) {
        kirim("POST", "/logout", null, j -> null, (Void d, Gagal g) -> { hapusSesi(); h.selesai(null, null); });
    }

    // ------------------------------------------------------------------ data
    public void jenis(Hasil<List<String>> h) {
        if (jenis != null) { h.selesai(jenis, null); return; }
        kirim("GET", "/jenis", null, j -> {
            List<String> l = new ArrayList<>();
            JSONArray a = j.getJSONArray("data");
            for (int i = 0; i < a.length(); i++) l.add(a.getString(i));
            return l;
        }, (List<String> l, Gagal g) -> { if (g == null) jenis = l; h.selesai(l, g); });
    }

    public void rekap(Hasil<Rekap> h) {
        kirim("GET", "/dashboard", null, j -> {
            Rekap r = new Rekap();
            r.totalBatang = j.getInt("totalBatang");
            r.totalVolume = j.getDouble("totalVolume");
            r.rataMedilin = j.getDouble("rataMedilin");
            r.rataPanjang = j.getDouble("rataPanjang");
            JSONArray a = j.getJSONArray("perJenis");
            for (int i = 0; i < a.length(); i++) {
                JSONObject o = a.getJSONObject(i);
                r.perJenis.add(new Rekap.Jenis(o.getString("jeniskayu"), o.getInt("batang"),
                        o.getDouble("volume"), o.getDouble("medilin"), o.getDouble("panjang")));
            }
            return r;
        }, h);
    }

    /** @param jenis saringan, atau null untuk semua */
    public void daftarKayu(String jenis, int halaman, Hasil<Halaman> h) {
        kirim("GET", "/kayu?page=" + halaman + (jenis == null ? "" : "&jenis=" + Uri.encode(jenis)), null, j -> {
            Halaman p = new Halaman();
            p.nomor = j.getInt("halaman");
            p.terakhir = j.getInt("halamanTerakhir");
            p.total = j.getInt("total");
            JSONArray a = j.getJSONArray("data");
            for (int i = 0; i < a.length(); i++) {
                JSONObject o = a.getJSONObject(i);
                p.data.add(new Kayu(o.getLong("id"), o.getString("jeniskayu"), o.getDouble("medilin"),
                        o.getDouble("panjang"), o.getDouble("volume")));
            }
            return p;
        }, h);
    }

    /** @param id data yang diubah, atau 0 untuk data baru */
    public void simpan(long id, String jenis, double pangkal, double ujung, double panjang, Hasil<Void> h) {
        JSONObject b = objek("jeniskayu", jenis, "diameter_pangkal", pangkal, "diameter_ujung", ujung, "panjang", panjang);
        kirim(id == 0 ? "POST" : "PUT", id == 0 ? "/kayu" : "/kayu/" + id, b, j -> null, h);
    }

    public void hapus(long id, Hasil<Void> h) { kirim("DELETE", "/kayu/" + id, null, j -> null, h); }

    // ------------------------------------------------------------------ bantu
    private <T> void kirim(String metode, String jalur, JSONObject badan, Baca<T> baca, Hasil<T> h) {
        String dasar = AlamatServer.url(alamatServer());
        String token = pref.getString("token", null);
        latar.execute(() -> {
            T data = null;
            Gagal gagal = null;
            try {
                data = baca.dari(Api.kirim(dasar, token, metode, jalur, badan));
            } catch (Gagal g) {
                gagal = g;
            } catch (JSONException e) {
                gagal = new Gagal(0, "Jawaban server tidak dikenali. Periksa alamat server.");
            }
            T d = data;
            Gagal g = gagal;
            utama.post(() -> h.selesai(d, g));
        });
    }

    private static JSONObject objek(Object... isi) {
        JSONObject o = new JSONObject();
        try {
            for (int i = 0; i < isi.length; i += 2) o.put((String) isi[i], isi[i + 1]);
        } catch (JSONException e) {
            throw new IllegalArgumentException(e);
        }
        return o;
    }
}
