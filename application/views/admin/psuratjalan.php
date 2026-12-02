
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        
    </div>

    <!-- Content Row -->

    <div class="row">
    <?php foreach ($mitrabisnis as $item): ?>
                                                        
        <div class="col-md-6 mt-3">
        <a href="<?php echo site_url('admin/surat_jalan/'.$item->id_mitra) ?>" class="btn btn-lg btn-primary"><i class="fas fa-home"></i> <?= $item->nama_mitra; ?> </a>
        </div>

        <?php endforeach; ?>
    </div>
 
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

