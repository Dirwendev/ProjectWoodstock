package com.perhutani.kayu.data;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.io.ByteArrayOutputStream;
import java.io.IOException;
import java.io.InputStream;
import java.io.OutputStream;
import java.net.HttpURLConnection;
import java.net.URL;
import java.nio.charset.StandardCharsets;
import java.util.Iterator;
import java.util.LinkedHashMap;
import java.util.Map;

/** Klien HTTP ke web service Laravel. Dipanggil dari thread latar, tidak pernah dari thread tampilan. */
final class Api {
    private static final int BATAS_SAMBUNG = 5000;
    private static final int BATAS_BACA = 30000;

    private Api() { }

    /** Kirim satu permintaan; jawaban selain 2xx dilempar sebagai Gagal. */
    static JSONObject kirim(String dasar, String token, String metode, String jalur, JSONObject badan) throws Gagal {
        if (dasar == null) throw new Gagal(0, "Alamat server belum benar.");
        HttpURLConnection h = null;
        int kode;
        String teks;
        try {
            h = (HttpURLConnection) new URL(dasar + jalur).openConnection();
            h.setConnectTimeout(BATAS_SAMBUNG);
            h.setReadTimeout(BATAS_BACA);
            h.setInstanceFollowRedirects(false);
            h.setRequestMethod(metode);
            h.setRequestProperty("Accept", "application/json");
            if (token != null) h.setRequestProperty("Authorization", "Bearer " + token);
            if (badan != null) {
                byte[] isi = badan.toString().getBytes(StandardCharsets.UTF_8);
                h.setDoOutput(true);
                h.setRequestProperty("Content-Type", "application/json; charset=utf-8");
                h.setFixedLengthStreamingMode(isi.length);
                try (OutputStream o = h.getOutputStream()) { o.write(isi); }
            }
            kode = h.getResponseCode();
            InputStream in = kode < 400 ? h.getInputStream() : h.getErrorStream();
            teks = in == null ? "" : baca(in);
        } catch (IOException | RuntimeException e) {
            throw new Gagal(0, "Server tidak bisa dihubungi. Periksa alamat server dan jaringan.");
        } finally {
            if (h != null) h.disconnect();
        }
        if (kode == 204) return new JSONObject();

        JSONObject j;
        try {
            j = new JSONObject(teks);
        } catch (JSONException e) {
            throw new Gagal(0, "Jawaban server tidak dikenali (kode " + kode + "). Periksa alamat server.");
        }
        if (kode >= 200 && kode < 300) return j;
        throw gagal(kode, j);
    }

    private static Gagal gagal(int kode, JSONObject j) {
        if (kode == 401) return new Gagal(kode, "Sesi Anda sudah habis. Silakan masuk lagi.");
        if (kode == 404) return new Gagal(kode, "Data tidak ditemukan.");
        if (kode == 429) return new Gagal(kode, j.optString("message", "Terlalu banyak permintaan."));
        if (kode == 422) {
            Map<String, String> kolom = new LinkedHashMap<>();
            JSONObject e = j.optJSONObject("errors");
            if (e != null) {
                for (Iterator<String> i = e.keys(); i.hasNext(); ) {
                    String nama = i.next();
                    JSONArray pesan = e.optJSONArray(nama);
                    if (pesan != null) kolom.put(nama, pesan.optString(0));
                }
            }
            String pertama = kolom.isEmpty() ? "Isian ditolak server." : kolom.values().iterator().next();
            return new Gagal(kode, pertama, kolom);
        }
        return new Gagal(kode, "Server sedang bermasalah (kode " + kode + ").");
    }

    private static String baca(InputStream in) throws IOException {
        try (InputStream s = in) {
            ByteArrayOutputStream o = new ByteArrayOutputStream();
            byte[] b = new byte[16384];
            int n;
            while ((n = s.read(b)) > 0) o.write(b, 0, n);
            return o.toString("UTF-8");
        }
    }
}
