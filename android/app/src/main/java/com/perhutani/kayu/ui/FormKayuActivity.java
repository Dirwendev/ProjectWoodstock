package com.perhutani.kayu.ui;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.ArrayAdapter;
import android.widget.AutoCompleteTextView;
import android.widget.TextView;

import androidx.appcompat.app.AppCompatActivity;

import com.google.android.material.appbar.MaterialToolbar;
import com.google.android.material.dialog.MaterialAlertDialogBuilder;
import com.google.android.material.textfield.TextInputLayout;
import com.perhutani.kayu.R;
import com.perhutani.kayu.core.Angka;
import com.perhutani.kayu.core.Kayu;
import com.perhutani.kayu.data.Gagal;
import com.perhutani.kayu.data.Repo;

import java.util.ArrayList;
import java.util.List;

/** Tambah data baru, atau ubah dan hapus data yang ada. */
public class FormKayuActivity extends AppCompatActivity {
    /** Kayu yang diubah; tidak diisi untuk data baru. */
    static final String KAYU = "kayu";
    /** Pesan untuk layar daftar setelah berhasil. */
    static final String PESAN = "pesan";

    private Repo repo;
    private Kayu kayu;
    private MaterialToolbar toolbar;
    private TextInputLayout tilJenis, tilPangkal, tilUjung, tilPanjang;
    private TextView tvPerkiraan, tvPesan;
    private View btnSimpan;
    private List<String> jenis = new ArrayList<>();

    @Override
    protected void onCreate(Bundle b) {
        super.onCreate(b);
        repo = Repo.get(this);
        kayu = (Kayu) getIntent().getSerializableExtra(KAYU);
        setContentView(R.layout.activity_form);
        toolbar = findViewById(R.id.toolbar);
        tilJenis = findViewById(R.id.tilJenis);
        tilPangkal = findViewById(R.id.tilPangkal);
        tilUjung = findViewById(R.id.tilUjung);
        tilPanjang = findViewById(R.id.tilPanjang);
        tvPerkiraan = findViewById(R.id.tvPerkiraan);
        tvPesan = findViewById(R.id.tvPesan);
        btnSimpan = findViewById(R.id.btnSimpan);

        toolbar.setTitle(kayu == null ? R.string.tambah : R.string.ubah);
        toolbar.setNavigationOnClickListener(v -> finish());
        btnSimpan.setOnClickListener(v -> simpan());
        for (TextInputLayout t : new TextInputLayout[] {tilPangkal, tilUjung, tilPanjang}) {
            Ui.saatDiketik(t.getEditText(), () -> { t.setError(null); perkirakan(); });
        }
        Ui.saatDiketik(tilJenis.getEditText(), () -> tilJenis.setError(null));

        if (kayu != null) {
            toolbar.inflateMenu(R.menu.form);
            toolbar.setOnMenuItemClickListener(i -> { tanyaHapus(); return true; });
            findViewById(R.id.tvInfo).setVisibility(View.VISIBLE);
            if (b == null) {
                ((AutoCompleteTextView) tilJenis.getEditText()).setText(kayu.jenis, false);
                tilPangkal.getEditText().setText(Angka.isian(kayu.medilin));
                tilUjung.getEditText().setText(Angka.isian(kayu.medilin));
                tilPanjang.getEditText().setText(Angka.isian(kayu.panjang));
            }
        }
        muatJenis();
    }

    private void muatJenis() {
        repo.jenis((l, g) -> {
            if (isFinishing() || isDestroyed() || Ui.sesiHabis(this, g)) return;
            if (g != null) { Ui.pesan(tvPesan, g.getMessage()); return; }
            jenis = l;
            ((AutoCompleteTextView) tilJenis.getEditText())
                    .setAdapter(new ArrayAdapter<>(this, android.R.layout.simple_list_item_1, l));
        });
    }

    private void perkirakan() {
        Double p = Angka.baca(Ui.isi(tilPangkal)), u = Angka.baca(Ui.isi(tilUjung)), l = Angka.baca(Ui.isi(tilPanjang));
        if (p == null || u == null || l == null) { tvPerkiraan.setText(R.string.perkiraan_kosong); return; }
        double d = Kayu.medilin(p, u);
        tvPerkiraan.setText(getString(R.string.perkiraan, Angka.format(d, 2), Angka.format(Kayu.volume(d, l), 6)));
    }

    /** Angka dalam batas, atau null sambil menampilkan kesalahan di kolomnya. */
    private Double periksa(TextInputLayout til, double min, double maks) {
        Double n = Angka.baca(Ui.isi(til));
        if (n == null) til.setError(getString(R.string.angka_salah));
        else if (n < min || n > maks) til.setError(getString(R.string.antara, Angka.isian(min), Angka.isian(maks)));
        else return n;
        return null;
    }

    private String periksaJenis() {
        String ketikan = Ui.isi(tilJenis).trim();
        for (String j : jenis) if (j.equalsIgnoreCase(ketikan)) return j;
        // Daftar jenis belum termuat: biarkan server yang memeriksa.
        if (jenis.isEmpty() && !ketikan.isEmpty()) return ketikan;
        tilJenis.setError(getString(R.string.jenis_wajib));
        return null;
    }

    private void simpan() {
        Ui.pesan(tvPesan, null);
        String j = periksaJenis();
        Double p = periksa(tilPangkal, 1, 300), u = periksa(tilUjung, 1, 300), l = periksa(tilPanjang, 0.1, 50);
        if (j == null || p == null || u == null || l == null) return;
        sibuk(true);
        repo.simpan(kayu == null ? 0 : kayu.id, j, p, u, l, (d, g) -> selesai(g, R.string.tersimpan));
    }

    private void tanyaHapus() {
        new MaterialAlertDialogBuilder(this)
                .setMessage(getString(R.string.hapus_tanya, kayu.jenis, kayu.id))
                .setNegativeButton(R.string.batal, null)
                .setPositiveButton(R.string.hapus, (d, w) -> {
                    sibuk(true);
                    repo.hapus(kayu.id, (x, g) -> selesai(g, R.string.terhapus));
                })
                .show();
    }

    private void selesai(Gagal g, int pesan) {
        if (isFinishing() || isDestroyed() || Ui.sesiHabis(this, g)) return;
        sibuk(false);
        // 404: data sudah dihapus dari tempat lain, jadi daftar perlu dimuat ulang.
        if (g == null || g.tidakAda()) {
            setResult(RESULT_OK, new Intent().putExtra(PESAN, g == null ? getString(pesan) : g.getMessage()));
            finish();
            return;
        }
        tilJenis.setError(g.kolom.get("jeniskayu"));
        tilPangkal.setError(g.kolom.get("diameter_pangkal"));
        tilUjung.setError(g.kolom.get("diameter_ujung"));
        tilPanjang.setError(g.kolom.get("panjang"));
        if (g.kolom.isEmpty()) Ui.pesan(tvPesan, g.getMessage());
    }

    private void sibuk(boolean ya) {
        btnSimpan.setEnabled(!ya);
        if (kayu != null) toolbar.getMenu().findItem(R.id.aksiHapus).setEnabled(!ya);
    }
}
