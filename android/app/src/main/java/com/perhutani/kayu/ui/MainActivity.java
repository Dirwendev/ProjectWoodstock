package com.perhutani.kayu.ui;

import android.os.Bundle;

import androidx.appcompat.app.AppCompatActivity;
import androidx.fragment.app.Fragment;

import com.google.android.material.appbar.MaterialToolbar;
import com.google.android.material.bottomnavigation.BottomNavigationView;
import com.google.android.material.dialog.MaterialAlertDialogBuilder;
import com.perhutani.kayu.R;
import com.perhutani.kayu.data.Repo;

/** Kerangka aplikasi setelah masuk: Dashboard dan Data kayu. */
public class MainActivity extends AppCompatActivity {
    private MaterialToolbar toolbar;

    @Override
    protected void onCreate(Bundle b) {
        super.onCreate(b);
        if (!Repo.get(this).sudahMasuk()) { Ui.keMasuk(this); return; }
        setContentView(R.layout.activity_main);
        toolbar = findViewById(R.id.toolbar);
        toolbar.setSubtitle(Repo.get(this).nama());
        toolbar.setOnMenuItemClickListener(i -> { tanyaKeluar(); return true; });

        BottomNavigationView nav = findViewById(R.id.nav);
        nav.setOnItemSelectedListener(i -> { buka(i.getItemId()); return true; });
        nav.setOnItemReselectedListener(i -> { });
        if (b == null) buka(R.id.navDashboard);
    }

    /** Dipanggil setelah pilihan menu bawah dipulihkan, misalnya sesudah layar diputar. */
    @Override
    protected void onPostCreate(Bundle b) {
        super.onPostCreate(b);
        if (toolbar != null) judul(((BottomNavigationView) findViewById(R.id.nav)).getSelectedItemId());
    }

    private void judul(int id) { toolbar.setTitle(id == R.id.navDashboard ? R.string.dashboard : R.string.data_kayu); }

    private void buka(int id) {
        judul(id);
        Fragment f = id == R.id.navDashboard ? new DashboardFragment() : new KayuFragment();
        getSupportFragmentManager().beginTransaction().replace(R.id.isi, f).commit();
    }

    private void tanyaKeluar() {
        new MaterialAlertDialogBuilder(this)
                .setMessage(R.string.keluar_tanya)
                .setNegativeButton(R.string.batal, null)
                .setPositiveButton(R.string.keluar, (d, w) -> {
                    toolbar.getMenu().findItem(R.id.aksiKeluar).setEnabled(false);
                    Repo.get(this).keluar((x, g) -> { if (!isDestroyed()) Ui.keMasuk(this); });
                })
                .show();
    }
}
