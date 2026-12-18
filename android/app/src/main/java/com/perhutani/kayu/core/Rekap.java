package com.perhutani.kayu.core;

import java.util.ArrayList;
import java.util.List;

/** Isi dashboard. */
public final class Rekap {
    public static final class Jenis {
        public final String nama;
        public final int batang;
        public final double volume, medilin, panjang;

        public Jenis(String nama, int batang, double volume, double medilin, double panjang) {
            this.nama = nama;
            this.batang = batang;
            this.volume = volume;
            this.medilin = medilin;
            this.panjang = panjang;
        }
    }

    public final List<Jenis> perJenis = new ArrayList<>();
    public int totalBatang;
    public double totalVolume, rataMedilin, rataPanjang;
}
