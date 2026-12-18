package com.perhutani.kayu.ui;

import android.os.Bundle;
import android.view.View;
import android.view.ViewGroup;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.fragment.app.Fragment;
import androidx.swiperefreshlayout.widget.SwipeRefreshLayout;

import com.google.android.material.progressindicator.LinearProgressIndicator;
import com.perhutani.kayu.R;
import com.perhutani.kayu.core.Angka;
import com.perhutani.kayu.core.Rekap;
import com.perhutani.kayu.data.Repo;

/** Ringkasan tebangan per jenis kayu. */
public class DashboardFragment extends Fragment {
    private SwipeRefreshLayout segar;

    public DashboardFragment() { super(R.layout.fragment_dashboard); }

    @Override
    public void onViewCreated(@NonNull View v, @Nullable Bundle b) {
        segar = v.findViewById(R.id.segar);
        segar.setColorSchemeResources(R.color.primer);
        segar.setOnRefreshListener(this::muat);
        muat();
    }

    private void muat() {
        View v = requireView();
        segar.setRefreshing(true);
        Repo.get(requireContext()).rekap((r, g) -> {
            if (getView() != v || Ui.sesiHabis(requireActivity(), g)) return;
            segar.setRefreshing(false);
            boolean ada = g == null && !r.perJenis.isEmpty();
            v.findViewById(R.id.kartuRingkas).setVisibility(ada ? View.VISIBLE : View.GONE);
            v.findViewById(R.id.kartuJenis).setVisibility(ada ? View.VISIBLE : View.GONE);
            if (g != null) Ui.kotakPesan(v, g.getMessage(), this::muat);
            else Ui.kotakPesan(v, ada ? null : getString(R.string.kosong), null);
            if (ada) isi(v, r);
        });
    }

    private void isi(View v, Rekap r) {
        teks(v, R.id.tvVolume, getString(R.string.volume_m3, Angka.format(r.totalVolume, 4)));
        teks(v, R.id.tvBatang, Angka.format(r.totalBatang, 0));
        teks(v, R.id.tvJenis, Angka.format(r.perJenis.size(), 0));
        teks(v, R.id.tvRata, getString(R.string.rata_semua, Angka.format(r.rataMedilin, 2), Angka.format(r.rataPanjang, 2)));

        ViewGroup box = v.findViewById(R.id.boxJenis);
        box.removeViews(1, box.getChildCount() - 1); // anak pertama adalah judul
        double terbesar = r.perJenis.get(0).volume;  // server mengurutkan dari volume terbesar
        for (Rekap.Jenis j : r.perJenis) {
            View i = getLayoutInflater().inflate(R.layout.item_rekap, box, false);
            teks(i, R.id.tvNama, j.nama);
            teks(i, R.id.tvVolume, Angka.format(j.volume, 4));
            teks(i, R.id.tvRincian, getString(R.string.rincian, Angka.format(j.batang, 0),
                    Angka.format(r.totalVolume > 0 ? j.volume / r.totalVolume * 100 : 0, 1),
                    Angka.format(j.medilin, 2), Angka.format(j.panjang, 2)));
            ((LinearProgressIndicator) i.findViewById(R.id.batang))
                    .setProgress(terbesar > 0 ? (int) Math.round(j.volume / terbesar * 1000) : 0);
            box.addView(i);
        }
    }

    private static void teks(View v, int id, String s) { ((TextView) v.findViewById(id)).setText(s); }
}
