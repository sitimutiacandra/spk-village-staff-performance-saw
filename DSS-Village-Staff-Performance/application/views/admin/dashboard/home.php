    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><?= $title ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><i class="nav-icon fas fa-tachometer-alt "></i> Home</li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="card">
            <div class="card-header">
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
                <h3 class="card-title"><center>Tabel User</center></h3>
                <div class="card-body">
                <table class="table table-hover">
                    <tbody>
                        <tr>
                            <td>Username</td>
                            <td>: <?= $username ?></td>
                        </tr>
                        <tr>
                            <td>Full Name</td>
                            <td>: <?= $full_name ?></td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>: <?= $email ?></td>
                        </tr>
                        <tr>
                            <td>Level</td>
                            <td>: <?= $level ?></td>
                        </tr>
                    </tbody>
                </table>
               

            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->

    </section>
    <!-- /.content -->