<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
	<h1 class="h2">Edit Bobot</h1>
</div>
<!-- table admin ppdb -->
<form method="post" enctype="multipart/form-data">
	<div class="mb-3">
		<label class="form-label">id bobot</label>
		<input type="number" name="id_bobot" class="form-control" value="<?php echo $tkt['id_bobot'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">id_kriteria</label>
		<input type="number" name="id_kriteria" class="form-control" value="<?php echo $tkt['id_kriteria'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">keterangan</label>
		<input type="text" name="keterangan" class="form-control" value="<?php echo $tkt['keterangan'] ?>">
	</div>
	<div class="mb-3">
		<label class="form-label">nilai</label>
		<input type="number" name="nilai" class="form-control" value="<?php echo $tkt['nilai'] ?>">
	</div>
	<div>
		<button class="btn btn-primary" onClick="return confirm('Yakin Simpan!')">Simpan</button>
	</div>
</form>