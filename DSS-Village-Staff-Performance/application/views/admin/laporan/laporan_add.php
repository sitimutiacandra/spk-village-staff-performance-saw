<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
	<h1 class="h2">Add Laporan</h1>
</div>
<!-- table admin ppdb -->
<form method="post" enctype="multipart/form-data">
	<div class="mb-3">
		<label class="form-label">id_perangkingan</label>
		<input type="number" name="id_perangkingan" class="form-control">
	</div>
    <div class="mb-3">
		<label class="form-label">id_staff</label>
		<input type="number" name="id_staff" class="form-control">
	</div>
	<div class="mb-3">	
		<label class="form-label">nama_staff</label>
		<input type="text" name="nama_staff" class="form-control">
	</div>
	<div class="mb-3">	
		<label class="form-label">nama_kriteria</label>
		<input type="text" name="nama_kriteria" class="form-control">
	</div>
    <div class="mb-3">	
		<label class="form-label">nilai_perangkingan</label>
		<input type="number" name="nilai_perangkingan" class="form-control">
	</div>
    <div class="mb-3">	
		<label class="form-label">tgl_penilaian</label>
		<input type="date" name="tgl_penilaian" class="form-control">
	</div>
    <div class="mb-3">	
		<label class="form-label">komentar</label>
		<input type="text" name="komentar" class="form-control">
	</div>
	<button class="btn btn-primary">Simpan</button>
	</div>
</form>