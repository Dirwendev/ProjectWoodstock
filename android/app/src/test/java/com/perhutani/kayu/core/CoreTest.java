package com.perhutani.kayu.core;

import static org.junit.Assert.assertEquals;
import static org.junit.Assert.assertNull;

import org.junit.Test;

public class CoreTest {
    @Test public void alamatServerDilengkapi() {
        assertEquals("http://192.168.1.5:8000/api", AlamatServer.url(" 192.168.1.5 "));
        assertEquals("http://10.0.2.2:8000/api", AlamatServer.url("10.0.2.2:8000/"));
        assertEquals("https://kayu.example.com/api", AlamatServer.url("https://kayu.example.com"));
        assertEquals("http://192.168.1.5/perhutani/public/api", AlamatServer.url("192.168.1.5/perhutani/public"));
        assertEquals("https://kayu-saya.vercel.app/api", AlamatServer.url("kayu-saya.vercel.app/"));
        assertEquals("http://localhost:8000/api", AlamatServer.url("http://localhost:8000/api"));
    }

    @Test public void alamatServerAnehDitolak() {
        for (String s : new String[] {null, "", "   ", "http://", "a b", "192.168.1.5:abc", "-x"}) assertNull(s, AlamatServer.url(s));
    }

    @Test public void angkaGayaIndonesia() {
        assertEquals("1.234,57", Angka.format(1234.565, 2));
        assertEquals("0,196350", Angka.format(0.19635, 6));
        assertEquals("506", Angka.format(506, 0));
        assertEquals("27,5", Angka.isian(27.5));
        assertEquals("1200", Angka.isian(1200));
    }

    @Test public void bacaAngka() {
        assertEquals(30.5, Angka.baca("30,5"), 0);
        assertEquals(30.25, Angka.baca(" 30.25 "), 0);
        for (String s : new String[] {null, "", "abc", "1,234", "-1", "1.2.3", "1e5", ","}) assertNull(s, Angka.baca(s));
    }

    @Test public void volumeSamaDenganServer() {
        double d = Kayu.medilin(30, 20);
        assertEquals(25, d, 0);
        assertEquals(0.196350, Kayu.volume(d, 4), 0.0000005);
        assertEquals(353.429174, Kayu.volume(300, 50), 0.0000005);
    }
}
