<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
	<h1 class="h2">Edit Perhitungan</h1>
</div>
<!-- table admin ppdb -->
<form method="post" enctype="multipart/form-data">
	<div class="mb-3">
		<label class="form-label">id perhitungan</label>
		<input type="number" name="id_perhitungan" class="form-control" value="<?php echo $prkr['id_perhitungan'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">id penilaian</label>
		<input type="number" name="id_penilaian" class="form-control" value="<?php echo $prkr['id_penilaian'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">id kriteria</label>
		<input type="number" name="id_kriteria" class="form-control" value="<?php echo $prkr['id_kriteria'] ?>">
	<div>
	<div class="mb-3">
		<label class="form-label">nialai perhitungan</label>
		<input type="number" name="nilai_perhitungan" class="form-control" value="<?php echo $prkr['nilai_perhitungan'] ?>">
    <div>  
		<button class="btn btn-primary" onClick="return confirm('Yakin Simpan!')">Simpan</button>
	</div>
</form>