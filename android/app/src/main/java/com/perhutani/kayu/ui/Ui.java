package com.perhutani.kayu.ui;

import android.app.Activity;
import android.content.Intent;
import android.text.Editable;
import android.text.TextWatcher;
import android.view.View;
import android.widget.TextView;
import android.widget.Toast;

import com.google.android.material.textfield.TextInputLayout;
import com.perhutani.kayu.R;
import com.perhutani.kayu.data.Gagal;
import com.perhutani.kayu.data.Repo;

/** Bantuan kecil untuk tampilan. */
final class Ui {
    private Ui() { }

    static String isi(TextInputLayout til) {
        return til.getEditText() == null ? "" : til.getEditText().getText().toString();
    }

    /** Pesan null menyembunyikan teksnya. */
    static void pesan(TextView t, String pesan) {
        t.setText(pesan);
        t.setVisibility(pesan == null ? View.GONE : View.VISIBLE);
    }

    /** Kotak pesan di tengah layar; ulang null berarti tanpa tombol coba lagi. */
    static void kotakPesan(View akar, String pesan, Runnable ulang) {
        akar.findViewById(R.id.boxPesan).setVisibility(pesan == null ? View.GONE : View.VISIBLE);
        ((TextView) akar.findViewById(R.id.tvPesan)).setText(pesan);
        View b = akar.findViewById(R.id.btnUlang);
        b.setVisibility(ulang == null ? View.GONE : View.VISIBLE);
        b.setOnClickListener(v -> { if (ulang != null) ulang.run(); });
    }

    static void saatDiketik(TextView t, Runnable r) {
        t.addTextChangedListener(new TextWatcher() {
            @Override public void beforeTextChanged(CharSequence s, int a, int b, int c) { }
            @Override public void onTextChanged(CharSequence s, int a, int b, int c) { }
            @Override public void afterTextChanged(Editable s) { r.run(); }
        });
    }

    /** Token ditolak server: kembali ke layar masuk. Mengembalikan true bila sudah ditangani. */
    static boolean sesiHabis(Activity a, Gagal g) {
        if (g == null || !g.sesiHabis()) return false;
        Toast.makeText(a, g.getMessage(), Toast.LENGTH_LONG).show();
        Repo.get(a).hapusSesi();
        keMasuk(a);
        return true;
    }

    static void keMasuk(Activity a) {
        a.startActivity(new Intent(a, LoginActivity.class)
                .addFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK));
    }
}
