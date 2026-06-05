<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
	<h1 class="h2">Edit Staff</h1>
</div>
<!-- table admin ppdb -->
<form method="post" enctype="multipart/form-data">
	<div class="mb-3">
		<label class="form-label">id_staff</label>
		<input type="number" name="id_staff" class="form-control" value="<?php echo $ptgs['id_staff'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">nama_staff</label>
		<input type="text" name="nama_staff" class="form-control" value="<?php echo $ptgs['nama_staff'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">jenis_kelamin</label>
		<input type="text" name="jenis_kelamin" class="form-control" value="<?php echo $ptgs['jenis_kelamin'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">alamat</label>
		<input type="text" name="alamat" class="form-control" value="<?php echo $ptgs['alamat'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">Jabatan</label>
		<input type="text" name="jabatan" class="form-control" value="<?php echo $ptgs['jabatan'] ?>">
	</div>
	<div>
		<button class="btn btn-primary" onClick="return confirm('Yakin Simpan!')">Simpan</button>
	</div>
</form>