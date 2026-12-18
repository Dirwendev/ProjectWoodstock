package com.perhutani.kayu.core;

import java.io.Serializable;

/** Satu batang kayu hasil tebangan. */
public final class Kayu implements Serializable {
    public final long id;
    public final String jenis;
    /** Rata-rata diameter (cm). */
    public final double medilin;
    public final double panjang;
    public final double volume;

    public Kayu(long id, String jenis, double medilin, double panjang, double volume) {
        this.id = id;
        this.jenis = jenis;
        this.medilin = medilin;
        this.panjang = panjang;
        this.volume = volume;
    }

    public static double medilin(double pangkal, double ujung) {
        return Math.round((pangkal + ujung) / 2 * 100) / 100.0;
    }

    /** Rumus server: π/4 × d² × panjang. Di aplikasi hanya untuk perkiraan sebelum disimpan. */
    public static double volume(double medilin, double panjang) {
        return Math.PI / 4 * Math.pow(medilin / 100, 2) * panjang;
    }
}
