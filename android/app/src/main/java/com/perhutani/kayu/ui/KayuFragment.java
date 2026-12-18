package com.perhutani.kayu.ui;

import android.app.Activity;
import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ArrayAdapter;
import android.widget.AutoCompleteTextView;
import android.widget.TextView;

import androidx.activity.result.ActivityResultLauncher;
import androidx.activity.result.contract.ActivityResultContracts;
import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.fragment.app.Fragment;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;
import androidx.swiperefreshlayout.widget.SwipeRefreshLayout;

import com.google.android.material.snackbar.Snackbar;
import com.perhutani.kayu.R;
import com.perhutani.kayu.core.Angka;
import com.perhutani.kayu.core.Kayu;
import com.perhutani.kayu.data.Repo;

import java.util.ArrayList;
import java.util.List;

/** Daftar kayu, terbaru di atas. Halaman berikutnya dimuat saat digulir ke bawah. */
public class KayuFragment extends Fragment {
    private final List<Kayu> data = new ArrayList<>();
    private final Adapter adapter = new Adapter();
    private SwipeRefreshLayout segar;
    private AutoCompleteTextView saring;
    /** Jenis yang disaring, atau null untuk semua. */
    private String jenis;
    private int halaman, terakhir;
    private boolean memuat;
    /** Jawaban dari permintaan lama (saringan sudah diganti) diabaikan. */
    private int urutan;

    private final ActivityResultLauncher<Intent> form = registerForActivityResult(
            new ActivityResultContracts.StartActivityForResult(), r -> {
                if (r.getResultCode() != Activity.RESULT_OK || getView() == null) return;
                String pesan = r.getData() == null ? null : r.getData().getStringExtra(FormKayuActivity.PESAN);
                if (pesan != null) Snackbar.make(requireView(), pesan, Snackbar.LENGTH_LONG).show();
                muatUlang();
            });

    public KayuFragment() { super(R.layout.fragment_kayu); }

    @Override
    public void onViewCreated(@NonNull View v, @Nullable Bundle b) {
        if (b != null) jenis = b.getString("jenis");
        segar = v.findViewById(R.id.segar);
        segar.setColorSchemeResources(R.color.primer);
        segar.setOnRefreshListener(this::muatUlang);
        v.findViewById(R.id.btnTambah).setOnClickListener(x -> bukaForm(null));

        RecyclerView daftar = v.findViewById(R.id.daftar);
        daftar.setAdapter(adapter);
        daftar.addOnScrollListener(new RecyclerView.OnScrollListener() {
            @Override public void onScrolled(@NonNull RecyclerView r, int dx, int dy) {
                int akhir = ((LinearLayoutManager) r.getLayoutManager()).findLastVisibleItemPosition();
                if (dy > 0 && !memuat && halaman < terakhir && akhir >= data.size() - 5) muat(halaman + 1);
            }
        });

        saring = v.findViewById(R.id.saring);
        saring.setOnItemClickListener((p, x, i, id) -> {
            jenis = i == 0 ? null : (String) p.getItemAtPosition(i);
            muatUlang();
        });
        muatUlang();
    }

    @Override
    public void onSaveInstanceState(@NonNull Bundle b) {
        super.onSaveInstanceState(b);
        b.putString("jenis", jenis);
    }

    private void isiSaringan() {
        View v = requireView();
        Repo.get(requireContext()).jenis((l, g) -> {
            if (getView() != v || g != null) return; // kegagalan sudah ditampilkan oleh daftar
            List<String> pilihan = new ArrayList<>();
            pilihan.add(getString(R.string.semua_jenis));
            pilihan.addAll(l);
            saring.setAdapter(new ArrayAdapter<>(requireContext(), android.R.layout.simple_list_item_1, pilihan));
            saring.setText(jenis == null ? pilihan.get(0) : jenis, false);
        });
    }

    private void muatUlang() {
        if (saring.getAdapter() == null) isiSaringan();
        muat(1);
    }

    private void muat(int nomor) {
        View v = requireView();
        int ini = ++urutan;
        memuat = true;
        segar.setRefreshing(true);
        Repo.get(requireContext()).daftarKayu(jenis, nomor, (h, g) -> {
            if (getView() != v || ini != urutan || Ui.sesiHabis(requireActivity(), g)) return;
            memuat = false;
            segar.setRefreshing(false);
            if (g != null) {
                // Data yang sudah tampil dibiarkan; layar kosong mendapat tombol coba lagi.
                if (data.isEmpty()) Ui.kotakPesan(v, g.getMessage(), this::muatUlang);
                else Snackbar.make(v, g.getMessage(), Snackbar.LENGTH_LONG)
                        .setAction(R.string.coba_lagi, x -> muat(nomor)).show();
                return;
            }
            halaman = h.nomor;
            terakhir = h.terakhir;
            if (nomor == 1) {
                data.clear();
                data.addAll(h.data);
                adapter.notifyDataSetChanged();
                ((RecyclerView) v.findViewById(R.id.daftar)).scrollToPosition(0);
            } else {
                int awal = data.size();
                data.addAll(h.data);
                adapter.notifyItemRangeInserted(awal, h.data.size());
            }
            ((TextView) v.findViewById(R.id.tvJumlah)).setText(getString(R.string.jumlah, Angka.format(h.total, 0)));
            Ui.kotakPesan(v, data.isEmpty() ? getString(R.string.kosong) : null, null);
        });
    }

    private void bukaForm(Kayu k) {
        form.launch(new Intent(requireContext(), FormKayuActivity.class).putExtra(FormKayuActivity.KAYU, k));
    }

    private static final class Baris extends RecyclerView.ViewHolder {
        final TextView jenis, ukuran, volume;

        Baris(View v) {
            super(v);
            jenis = v.findViewById(R.id.tvJenis);
            ukuran = v.findViewById(R.id.tvUkuran);
            volume = v.findViewById(R.id.tvVolume);
        }
    }

    private final class Adapter extends RecyclerView.Adapter<Baris> {
        @NonNull @Override
        public Baris onCreateViewHolder(@NonNull ViewGroup p, int tipe) {
            return new Baris(getLayoutInflater().inflate(R.layout.item_kayu, p, false));
        }

        @Override
        public void onBindViewHolder(@NonNull Baris b, int i) {
            Kayu k = data.get(i);
            b.jenis.setText(k.jenis);
            b.ukuran.setText(getString(R.string.ukuran, Angka.format(k.medilin, 2), Angka.format(k.panjang, 2)));
            b.volume.setText(getString(R.string.volume_m3, Angka.format(k.volume, 6)));
            b.itemView.setOnClickListener(v -> bukaForm(k));
        }

        @Override public int getItemCount() { return data.size(); }
    }
}
