<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
	<h1 class="h2">Edit User</h1>
</div>
<!-- table admin ppdb -->
<form method="post" enctype="multipart/form-data">
	<div class="mb-3">
		<label class="form-label">id user</label>
		<input type="number" name="id_user" class="form-control" value="<?php echo $usr['id_user'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">username</label>
		<input type="text" name="username" class="form-control" value="<?php echo $usr['username'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">password</label>
		<input type="number" name="password" class="form-control" value="<?php echo $usr['password'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">full_name</label>
		<input type="text" name="full_name" class="form-control" value="<?php echo $usr['full_name'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">email</label>
		<input type="text" name="email" class="form-control" value="<?php echo $usr['email'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">level</label>
		<input type="text" name="level" class="form-control" value="<?php echo $usr['level'] ?>">
	</div>
	<div>
		<button class="btn btn-primary" onClick="return confirm('Yakin Simpan!')">Simpan</button>
	</div>
</form>