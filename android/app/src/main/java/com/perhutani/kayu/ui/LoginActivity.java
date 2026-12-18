package com.perhutani.kayu.ui;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.view.inputmethod.EditorInfo;
import android.widget.TextView;

import androidx.appcompat.app.AlertDialog;
import androidx.appcompat.app.AppCompatActivity;

import com.google.android.material.button.MaterialButton;
import com.google.android.material.dialog.MaterialAlertDialogBuilder;
import com.google.android.material.textfield.TextInputLayout;
import com.perhutani.kayu.R;
import com.perhutani.kayu.core.AlamatServer;
import com.perhutani.kayu.data.Gagal;
import com.perhutani.kayu.data.Repo;

/** Masuk atau daftar, dan mengatur alamat server. */
public class LoginActivity extends AppCompatActivity {
    private Repo repo;
    private TextInputLayout tilNama, tilEmail, tilSandi, tilUlangi;
    private TextView tvPesan;
    private MaterialButton btnMasuk, btnGanti, btnServer;
    private boolean mendaftar;

    @Override
    protected void onCreate(Bundle b) {
        super.onCreate(b);
        repo = Repo.get(this);
        if (repo.sudahMasuk()) { keUtama(); return; }
        setContentView(R.layout.activity_login);
        tilNama = findViewById(R.id.tilNama);
        tilEmail = findViewById(R.id.tilEmail);
        tilSandi = findViewById(R.id.tilSandi);
        tilUlangi = findViewById(R.id.tilUlangi);
        tvPesan = findViewById(R.id.tvPesan);
        btnMasuk = findViewById(R.id.btnMasuk);
        btnGanti = findViewById(R.id.btnGanti);
        btnServer = findViewById(R.id.btnServer);

        btnMasuk.setOnClickListener(v -> kirim());
        btnGanti.setOnClickListener(v -> { mendaftar = !mendaftar; aturMode(); });
        btnServer.setOnClickListener(v -> tanyaServer());
        for (TextInputLayout t : new TextInputLayout[] {tilSandi, tilUlangi}) {
            t.getEditText().setOnEditorActionListener((v, id, e) -> {
                if (id != EditorInfo.IME_ACTION_DONE) return false;
                kirim();
                return true;
            });
        }
        mendaftar = b != null && b.getBoolean("mendaftar");
        aturMode();
        tampilkanServer();
        if (repo.alamatServer().isEmpty()) tanyaServer();
    }

    @Override
    protected void onSaveInstanceState(Bundle b) {
        super.onSaveInstanceState(b);
        b.putBoolean("mendaftar", mendaftar);
    }

    private void aturMode() {
        int tampil = mendaftar ? View.VISIBLE : View.GONE;
        tilNama.setVisibility(tampil);
        tilUlangi.setVisibility(tampil);
        tilSandi.getEditText().setImeOptions(mendaftar ? EditorInfo.IME_ACTION_NEXT : EditorInfo.IME_ACTION_DONE);
        btnMasuk.setText(mendaftar ? R.string.daftar : R.string.masuk);
        btnGanti.setText(mendaftar ? R.string.ke_masuk : R.string.ke_daftar);
        bersihkan();
    }

    private void bersihkan() {
        for (TextInputLayout t : new TextInputLayout[] {tilNama, tilEmail, tilSandi, tilUlangi}) t.setError(null);
        Ui.pesan(tvPesan, null);
    }

    private void sibuk(boolean ya) {
        btnMasuk.setEnabled(!ya);
        btnGanti.setEnabled(!ya);
        btnServer.setEnabled(!ya);
    }

    /** Isian diperiksa oleh server, supaya aturannya selalu sama dengan web. */
    private void kirim() {
        if (!btnMasuk.isEnabled()) return;
        bersihkan();
        sibuk(true);
        String email = Ui.isi(tilEmail), sandi = Ui.isi(tilSandi);
        if (mendaftar) repo.daftar(Ui.isi(tilNama), email, sandi, Ui.isi(tilUlangi), this::selesai);
        else repo.masuk(email, sandi, this::selesai);
    }

    private void selesai(Void d, Gagal g) {
        if (isFinishing() || isDestroyed()) return;
        sibuk(false);
        if (g == null) { keUtama(); return; }
        tilNama.setError(g.kolom.get("name"));
        tilEmail.setError(g.kolom.get("email"));
        tilSandi.setError(g.kolom.get("password"));
        if (g.kolom.isEmpty()) Ui.pesan(tvPesan, g.getMessage());
    }

    private void keUtama() {
        startActivity(new Intent(this, MainActivity.class));
        finish();
    }

    private void tampilkanServer() { btnServer.setText(getString(R.string.server, repo.alamatServer())); }

    private void tanyaServer() {
        View v = getLayoutInflater().inflate(R.layout.dialog_server, null);
        TextInputLayout til = v.findViewById(R.id.tilServer);
        til.getEditText().setText(repo.alamatServer());
        AlertDialog d = new MaterialAlertDialogBuilder(this)
                .setTitle(R.string.server_judul)
                .setView(v)
                .setNegativeButton(R.string.batal, null)
                .setPositiveButton(R.string.simpan, null)
                .show();
        // Dipasang setelah show() supaya dialog tetap terbuka bila alamatnya salah.
        d.getButton(AlertDialog.BUTTON_POSITIVE).setOnClickListener(x -> {
            if (AlamatServer.url(Ui.isi(til)) == null) { til.setError(getString(R.string.server_salah)); return; }
            repo.setAlamatServer(Ui.isi(til));
            tampilkanServer();
            bersihkan();
            d.dismiss();
        });
    }
}
