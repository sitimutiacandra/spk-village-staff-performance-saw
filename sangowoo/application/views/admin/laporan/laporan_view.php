<?php $laporan; ?>
 <!-- Content Header (Page header) -->
 <section class="content-header">
     <div class="container-fluid">
         <div class="row mb-2">
             <div class="col-sm-6">
                 <h1><?= $title ?></h1>
             </div>
             <div class="col-sm-6">
                 <ol class="breadcrumb float-sm-right">
                     <li class="breadcrumb-item"><a href="dashboard">Home</a></li>
                     <li class="breadcrumb-item active">Laporan</li>
                 </ol>
             </div>
         </div>
     </div><!-- /.container-fluid -->
 </section>
 <section class="content">
     <div class="card">
         <div class="card-header">
             <h3 class="card-title"><?= $sub_title ?></h3>
             <br>
             <?php echo anchor('admin/laporan/add','<button class="btn btn-primary btn-flat btn-sm pull-right">Tambahkan Laporan</button>');?>
             <div class="card-tools">
                 <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                     <i class="fas fa-minus"></i>
                 </button>
                 <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                     <i class="fas fa-times"></i>
                 </button>
             </div>
         </div>
         
         <div class="card-body">
            <?php
if (count($hasil) > 0){
    $i=1;
?>
            <table id="tabeldata" class="table table-bordered table-striped" width="100%">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Id Staff</th>
                  <th>Nama Staff</th>
                  <th>Nama Kriteria</th>
                  <th>Nilai Perangkingan</th>
                  <th>Tgl Penilaian</th>
                  <th>Komentar</th>
                  <th width="9%">Aksi</th>
                </tr>
              </thead>
              <tbody>
<?php
  foreach ($hasil as $key => $list){
?>
                <tr>
                <td><?php echo $list['id_laporan'];?></td>
                <td><?php echo $list['id_staff'];?></td>
                <td><?php echo $list['nama_staff'];?></td>
                  <td><?php echo $list['id_kriteria'];?></td>
                  <td><?php echo $list['nilai_perangkingan'];?></td>
                  <td><?php echo $list['tgl_penilaian'];?></td>
                  <td><?php echo $list['komentar'];?></td>
                  <td>
                    <a href="<?php echo base_url("admin/laporan/edit/".$list['id_laporan']) ?>"><i class="fa fa-edit" onClick="return confirm('Mau ubah')"></i></a>
                    &nbsp;&nbsp;&nbsp;
                    <a href="<?php echo base_url("admin/laporan/delete/".$list['id_laporan']) ?>"><i class="fa fa-trash" onClick="return confirm('Hapus')"></i></a>
                  </td>
                </tr>
<?php
$i++;
                  }
                  ?>
              </tbody>
            </table>
<?php
}
else{
?>
    <p class="text-muted">Data not available...</p>
<?php
}
?>
              </div>
         <!-- /.card-body -->
     </div>
 </section>