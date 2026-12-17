{{-- Dropdown jenis kayu. Tanpa JavaScript tetap berfungsi sebagai <select> biasa. --}}
<style>
    .pilih { position: relative; width: min(260px, 100%); }
    .pilih input { width: 100%; box-sizing: border-box; padding: 8px 28px 8px 8px; font: inherit; }
    .pilih::after { content: "▾"; position: absolute; right: 10px; top: 8px; pointer-events: none; color: #4b5563; }
    .pilih ul { position: absolute; z-index: 10; left: 0; right: 0; top: 100%; max-height: 240px; overflow-y: auto; margin: 2px 0 0; padding: 4px 0;
                list-style: none; background: #fff; border: 1px solid #9ca3af; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,.15); }
    .pilih li { padding: 9px 12px; cursor: pointer; }
    .pilih li[aria-selected=true] { background: #1f3727; color: #fff; }
    .pilih li.kosong { color: #4b5563; cursor: default; }
</style>
<select name="jeniskayu" id="jeniskayu" aria-label="Jenis kayu" required>
    <option value="">Pilih jenis kayu</option>
    @foreach (config('kayu.jenis') as $jenis)
        <option value="{{ $jenis }}" @selected($terpilih === $jenis)>{{ $jenis }}</option>
    @endforeach
</select>
<script>
(() => {
    const select = document.getElementById('jeniskayu');
    const semua = [...select.options].map(o => o.value).filter(Boolean);
    const kotak = document.createElement('div');
    kotak.className = 'pilih';
    kotak.innerHTML = '<input type="text" role="combobox" autocomplete="off" aria-label="Jenis kayu" aria-autocomplete="list" aria-expanded="false" aria-controls="daftar-jenis" placeholder="Cari jenis kayu" required><ul id="daftar-jenis" role="listbox" hidden></ul>';
    select.after(kotak);
    select.hidden = true;
    select.required = false; // diperiksa lewat kotak pencarian

    const input = kotak.querySelector('input');
    const daftar = kotak.querySelector('ul');
    let hasil = [];
    let aktif = 0;

    function pilih(nilai) {
        select.value = nilai;
        input.value = nilai;
        input.setCustomValidity('');
        tutup();
    }
    function tutup() {
        daftar.hidden = true;
        input.setAttribute('aria-expanded', 'false');
        input.removeAttribute('aria-activedescendant');
    }
    function buka(cari) {
        const kata = cari.trim().toLowerCase();
        const awalan = j => j.toLowerCase().startsWith(kata);
        hasil = semua.filter(j => j.toLowerCase().includes(kata)).sort((a, b) => awalan(b) - awalan(a));
        aktif = Math.max(0, hasil.indexOf(select.value));
        daftar.replaceChildren(...(hasil.length ? hasil : ['Jenis kayu tidak ditemukan']).map((teks, i) => {
            const li = document.createElement('li');
            li.textContent = teks;
            if (hasil.length) {
                li.id = 'jenis-' + i;
                li.setAttribute('role', 'option');
            } else {
                li.className = 'kosong';
            }
            return li;
        }));
        daftar.hidden = false;
        input.setAttribute('aria-expanded', 'true');
        tandai();
    }
    function tandai() {
        if (!hasil.length) return input.removeAttribute('aria-activedescendant');
        [...daftar.children].forEach((li, i) => li.setAttribute('aria-selected', i === aktif));
        input.setAttribute('aria-activedescendant', 'jenis-' + aktif);
        daftar.children[aktif].scrollIntoView({ block: 'nearest' });
    }

    input.addEventListener('focus', () => { input.select(); buka(''); });
    input.addEventListener('click', () => { if (daftar.hidden) buka(''); });
    input.addEventListener('input', () => {
        // Hanya nama yang persis ada di daftar yang diterima.
        const cocok = semua.find(j => j.toLowerCase() === input.value.trim().toLowerCase());
        select.value = cocok || '';
        input.setCustomValidity(cocok || !input.value ? '' : 'Pilih jenis kayu dari daftar.');
        buka(input.value);
    });
    input.addEventListener('blur', () => { if (select.value) input.value = select.value; tutup(); });
    input.addEventListener('keydown', e => {
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            if (daftar.hidden) return buka('');
            if (!hasil.length) return;
            aktif = (aktif + (e.key === 'ArrowDown' ? 1 : -1) + hasil.length) % hasil.length;
            tandai();
        } else if (e.key === 'Enter' && !daftar.hidden) {
            e.preventDefault(); // pilih jenis, jangan kirim form
            if (hasil.length) pilih(hasil[aktif]);
        } else if (e.key === 'Escape') {
            tutup();
        }
    });
    // mousedown dicegah supaya kotak tidak kehilangan fokus sebelum pilihan diklik.
    daftar.addEventListener('mousedown', e => e.preventDefault());
    daftar.addEventListener('click', e => {
        const li = e.target.closest('[role=option]');
        if (li) pilih(li.textContent);
    });

    input.value = select.value;
})();
</script>
