package com.perhutani.kayu.data;

import java.util.Collections;
import java.util.Map;

/** Permintaan ke server tidak berhasil. */
public final class Gagal extends Exception {
    /** Kode HTTP, atau 0 bila server tidak terjangkau. */
    public final int kode;
    /** Pesan per kolom dari validasi server (kode 422). */
    public final Map<String, String> kolom;

    Gagal(int kode, String pesan) { this(kode, pesan, Collections.emptyMap()); }

    Gagal(int kode, String pesan, Map<String, String> kolom) {
        super(pesan);
        this.kode = kode;
        this.kolom = kolom;
    }

    public boolean sesiHabis() { return kode == 401; }

    public boolean tidakAda() { return kode == 404; }
}
