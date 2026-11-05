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


<?php echo form_open('kayu/proses'); ?>
<table class="data" border="0">
<th><h2>Tambah Data Kayu</h2></th>
<th></th>
<th><?php echo form_submit('add', 'Tambah Data', array('class' => 'btn btn-primary')); ?></th>
    <tr>
        <td>Jenis Kayu</td>
        <td>:</td>
        <td><?php echo form_input('jeniskayu', '', 'required=required'); ?></td>
    </tr>
    <tr>
        <td>Diameter pangkal (cm)</td>
        <td>:</td>
        <td><?php echo form_input(array('type' => 'number', 'name' => 'diameter_pangkal', 'step' => '0.01', 'min' => '0.01', 'required' => 'required')); ?></td>
    </tr>
    <tr>
        <td>Diameter ujung (cm)</td>
        <td>:</td>
        <td><?php echo form_input(array('type' => 'number', 'name' => 'diameter_ujung', 'step' => '0.01', 'min' => '0.01', 'required' => 'required')); ?></td>
    </tr>
    <tr>
        <td>Panjang (m)</td>
        <td>:</td>
        <td><?php echo form_input(array('type' => 'number', 'name' => 'panjang', 'step' => '0.01', 'min' => '0.01', 'required' => 'required')); ?></td>
    </tr></table>
<?php echo form_close(); ?>