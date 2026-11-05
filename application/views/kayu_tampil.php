<style>
    body { font-family: system-ui, sans-serif; background: #f3f4f6; margin: 0; }
    .container { max-width: 900px; margin: 40px auto; background: #fff;
                 padding: 24px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
    .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .btn { padding: 6px 12px; border-radius: 6px; text-decoration: none;
           color: #fff; font-size: 14px; border: 0; cursor: pointer; }
    .btn-primary { background: #7c3003; }
    .btn-edit    { background: #f59e0b; }
    .btn-danger  { background: #dc2626; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data th { background: #1f3727; color: #fff; text-align: left; padding: 10px; }
    table.data td { padding: 10px; border-bottom: 1px solid #e5e7eb; }
    table.data tr:nth-child(even) { background: #f9fafb; }
    table.data tr:hover { background: #eff6ff; }
</style>
<div style="padding: 8px 12px; margin-bottom: 16px;">
    <h2>Data Hasil Tebangan Kayu</h2>
    <a href="<?= site_url('kayu/add') ?>" class="btn btn-primary">Tambah</a>
</div>

<table class="data" border="1">
    <tr> 
        <th>No.</th>
        <th>Jenis Kayu</th>
        <th>Diameter rata-rata / medilin (cm)</th>
        <th>Panjang (m)</th>
        <th>Volume (m³)</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    foreach ($kayu as $row) {
    ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row->jeniskayu; ?></td>
            <td><?= $row->medilin; ?></td>
            <td><?= number_format((float) $row->panjang, 2, ',', '.'); ?></td>
            <td><?= number_format((float) $row->volume, 6, ',', '.'); ?></td>
            <td>
                <a href="<?= site_url('kayu/edit/' . $row->id_kayu); ?>"><button class="btn btn-edit">Edit</button></a>
                <?php echo form_open('kayu/delete', array('style' => 'display: inline;', 'onsubmit' => "return confirm('Apakah Anda yakin ingin menghapus data ini?')")); ?>
                    <?php echo form_hidden('id', $row->id_kayu); ?>
                    <?php echo form_submit('delete', 'Hapus', array('class' => 'btn btn-danger')); ?>
                <?php echo form_close(); ?>
            </td>
        </tr>
    <?php } ?>
</table>