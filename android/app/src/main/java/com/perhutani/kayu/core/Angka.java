package com.perhutani.kayu.core;

import java.text.DecimalFormat;
import java.text.DecimalFormatSymbols;
import java.util.Locale;

/** Angka gaya Indonesia: 1.234,56. */
public final class Angka {
    private Angka() { }

    private static final DecimalFormatSymbols SIMBOL = new DecimalFormatSymbols(Locale.US);
    static {
        SIMBOL.setGroupingSeparator('.');
        SIMBOL.setDecimalSeparator(',');
    }

    public static String format(double n, int desimal) {
        DecimalFormat f = new DecimalFormat("#,##0", SIMBOL);
        f.setMinimumFractionDigits(desimal);
        f.setMaximumFractionDigits(desimal);
        f.setRoundingMode(java.math.RoundingMode.HALF_UP);
        return f.format(n);
    }

    /** Untuk isi kolom form: tanpa pemisah ribuan dan tanpa nol di belakang. */
    public static String isian(double n) {
        DecimalFormat f = new DecimalFormat("0.##", SIMBOL);
        f.setRoundingMode(java.math.RoundingMode.HALF_UP);
        return f.format(n);
    }

    /** Membaca "30,5" atau "30.5"; null bila bukan angka dengan maksimal 2 desimal. */
    public static Double baca(String s) {
        s = s == null ? "" : s.trim().replace(',', '.');
        return s.matches("\\d{1,9}(\\.\\d{1,2})?") ? Double.valueOf(s) : null;
    }
}
