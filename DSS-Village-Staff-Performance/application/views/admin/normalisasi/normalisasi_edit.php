<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
	<h1 class="h2">Edit Normalisasi</h1>
</div>
<!-- table admin ppdb -->
<form method="post" enctype="multipart/form-data">
	<div class="mb-3">
		<label class="form-label">id normalisasi</label>
		<input type="number" name="id_normalisasi" class="form-control" value="<?php echo $tkt['id_normalisasi'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">id penilaian</label>
		<input type="number" name="id_penilaian" class="form-control" value="<?php echo $tkt['id_penilaian'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">id_kriteria</label>
		<input type="number" name="id_kriteria" class="form-control" value="<?php echo $tkt['id_kriteria'] ?>">
	</div>
	<div class="mb-3">
		<label class="form-label">nilai_normalisasi</label>
		<input type="number" name="nilai_normalisasi" class="form-control" value="<?php echo $tkt['nilai_normalisasi'] ?>">
	</div>
	<div>
		<button class="btn btn-primary" onClick="return confirm('Yakin Simpan!')">Simpan</button>
	</div>
</form>