<?php
// Minimal full-page form for inserting infra log.
// Expects $lantai, $tanggal and $waktu from controller.
?>
<?php
// determine attributes to prevent manual edits if controller provided values
$hari_attr = (!empty($tanggal)) ? 'readonly' : '';
$jam_attr  = (!empty($waktu)) ? 'readonly' : '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Insert Infra Log</title>
    <?php // load styles passed from controller, fallback to bootstrap ?>
    <?php if (!empty($styles) && is_array($styles)): ?>
        <?php foreach ($styles as $s): ?>
            <?php $href = (strpos($s, 'http') === 0) ? $s : base_url($s); ?>
            <link rel="stylesheet" href="<?= $href ?>">
        <?php endforeach; ?>
    <?php else: ?>
        <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <?php endif; ?>
    <style>body{padding:20px;}</style>
</head>
<body>

<div class="container">
    <h3>Insert Infra Log</h3>
    <form id="infraLogForm">

        <div class="mb-3">
            <label class="form-label">Nama Karyawan</label>
            <input type="text" name="nama_karyawan" class="form-control" required>
        </div>
         <div class="mb-3">
            <label class="form-label">Humidity</label>
            <input type="number" name="humidity" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Temperatur</label>
            <input type="number" name="temperatur" step="0.01" class="form-control" required>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="hari" class="form-control" value="<?= htmlspecialchars($tanggal) ?>" <?= $hari_attr ?> required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Waktu</label>
                <input type="time" name="jam" class="form-control" value="<?= htmlspecialchars($waktu) ?>" <?= $jam_attr ?> required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Lantai</label>
                <select name="lantai" class="form-control" required>
                    <?php if ($lantai === '' || $lantai === null): ?>
                        <option value="">-- Pilih Lantai --</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                    <?php else: ?>
                        <option value="<?= $lantai ?>">Lantai <?= $lantai ?></option>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
<?php // load scripts passed from controller, fallback to jquery + bootstrap bundle ?>
<?php if (!empty($scripts) && is_array($scripts)): ?>
    <?php foreach ($scripts as $sc): ?>
        <?php $src = (strpos($sc, 'http') === 0) ? $sc : base_url($sc); ?>
        <script src="<?= $src ?>"></script>
    <?php endforeach; ?>
<?php else: ?>
    <script src="<?= base_url('assets/js/jquery.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
<?php endif; ?>
</body>
<script>
$('#infraLogForm').on('submit', function(e){
    e.preventDefault();

    let form = $(this);
    let btn = form.find('button[type=submit]');
    btn.prop('disabled', true);

    $.ajax({
        type: 'POST',
        url: '<?= base_url("/SubmitInfraLog/index") ?>',
        data: form.serialize(),
        dataType: 'json',
        beforeSend: function(){
            message.loadingProses("Menyimpan data infra...");
        },
        error: function(){
            toastr.error("Gagal menghubungi server");
            message.closeLoading();
            // let url = '< ?= base_url("/SubmitInfraLog/index") ?>'
            // console.log(url);
            btn.prop('disabled', false);
        },
        success: function(resp){
            if(resp.status){
                toastr.success(resp.message);
                setTimeout(function(){
                    window.location.href = '<?= base_url("login") ?>';
                }, 2500);
            } else {
                toastr.error(resp.message || 'Gagal menyimpan data');
                btn.prop('disabled', false);
            }
            message.closeLoading();
        },
        error: function (err) {
                    toastr.error("Terjadi kesalahan saat menginput.");
                    console.error(err.responseText);
                }
    });
});
</script>
</html>
