package com.perhutani.kayu.core;

/** Mengubah alamat yang diketik pengguna (mis. 192.168.1.5) menjadi alamat dasar API. */
public final class AlamatServer {
    private AlamatServer() { }

    /** Port bawaan "php artisan serve". */
    private static final String PORT = ":8000";

    /** Misalnya http://192.168.1.5:8000/api, atau null bila alamat tidak masuk akal. */
    public static String url(String ketikan) {
        String s = ketikan == null ? "" : ketikan.trim();
        boolean lengkap = s.matches("(?i)https?://.*");
        // Hosting Vercel selalu https dan tanpa port.
        boolean vercel = s.matches("(?i)[a-z0-9-]+\\.vercel\\.app(/.*)?");
        if (!lengkap) s = (vercel ? "https://" : "http://") + s;
        while (s.endsWith("/")) s = s.substring(0, s.length() - 1);
        if (!s.matches("(?i)https?://[a-z0-9]([a-z0-9.-]*[a-z0-9])?(:\\d{1,5})?(/[\\w./-]*)?")) return null;
        String tanpaSkema = s.substring(s.indexOf("://") + 3);
        // Hanya nama atau IP: pakai port Laravel. Alamat yang ditulis lengkap tidak diubah.
        if (!lengkap && !vercel && tanpaSkema.indexOf(':') < 0 && tanpaSkema.indexOf('/') < 0) s += PORT;
        return s.endsWith("/api") ? s : s + "/api";
    }
}
