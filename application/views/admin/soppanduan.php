                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Content Row -->

                    <div class="row">
                        <div class="col">
                            <?= $this->session->flashdata('message'); ?>
                        </div>
                    </div>

                    <div class="row">


                        <!-- Area Chart -->
                        <div class="col-xl col-lg">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <button type="button" class="btn btn-primary" data-toggle="modal"
                                        data-target="#ModalPen">Tambah SOP / Panduan</button>



                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                    <div class="table-responsive">
                                        <table id="table1" class="table">

                                            <thead>

                                                <tr>
                                                    <th>No</th>

                                                    <th>Nama</th>
                                                    <th>Deskripsi</th>
                                                    <th>Category</th>
                                                    <th>Link</th>
                                                    <th>Aksi</th>

                                                </tr>

                                            </thead>

                                            <tbody>
                                                <?php    
        $count = 0;  
        foreach ($sop_panduan as $rows) { 
            $count++;
    ?>
                                                <tr>
                                                    <td><?= $count; ?></td>

                                                    <td><?= $rows->title; ?></td>
                                                    <td><?= $rows->description; ?></td>
                                                    <td>
                                                        <?php 
        if ($rows->category == 1) {
            echo "SOP";
        } elseif ($rows->category == 2) {
            echo "PANDUAN";
        } else {
            echo "Tidak Diketahui"; // Untuk nilai kategori yang tidak dikenal
        }
    ?>
                                                    </td>
                                                    <td><?= $rows->link; ?></td>

                                                    <td>
                                                        <!-- Tombol Edit -->
                                                        <button type="button" class="btn btn-warning mr-2"
                                                            data-toggle="modal"
                                                            data-target="#modalEdit<?= $rows->id; ?>">
                                                            <i class="fa fa-edit"></i> Edit
                                                        </button>



                                                        <!-- Modal Edit -->
                                                        <div class="modal fade" id="modalEdit<?= $rows->id; ?>"
                                                            tabindex="-1" role="dialog"
                                                            aria-labelledby="editModalLabel<?= $rows->id; ?>"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered"
                                                                role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="editModalLabel<?= $rows->id; ?>">Edit
                                                                            SOP / Panduan</h5>
                                                                        <button type="button" class="close"
                                                                            data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <form
                                                                        action="<?= base_url('admin/update_soppanduan/' . $rows->id); ?>"
                                                                        method="post">
                                                                        <div class="modal-body">
                                                                            <!-- Title -->
                                                                            <div class="form-group">
                                                                                <label for="title">Title:</label>
                                                                                <input type="text" name="title"
                                                                                    class="form-control"
                                                                                    value="<?= $rows->title; ?>"
                                                                                    required>
                                                                            </div>
                                                                            <!-- Description -->
                                                                            <div class="form-group">
                                                                                <label
                                                                                    for="description">Description:</label>
                                                                                <textarea name="description"
                                                                                    class="form-control" rows="3"
                                                                                    required><?= $rows->description; ?></textarea>
                                                                            </div>
                                                                            <!-- Category -->
                                                                            <div class="form-group">
                                                                                <label for="category">Category:</label>
                                                                                <select name="category"
                                                                                    class="form-control" required>
                                                                                    <option value="1"
                                                                                        <?= $rows->category == 1 ? 'selected' : ''; ?>>
                                                                                        SOP</option>
                                                                                    <option value="2"
                                                                                        <?= $rows->category == 2 ? 'selected' : ''; ?>>
                                                                                        PANDUAN</option>
                                                                                </select>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label for="link">Link:</label>
                                                                                <input type="text" name="link"
                                                                                    class="form-control"
                                                                                    value="<?= $rows->link; ?>"
                                                                                    required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button"
                                                                                class="btn btn-secondary"
                                                                                data-dismiss="modal">Batal</button>
                                                                            <button type="submit"
                                                                                class="btn btn-primary">Simpan
                                                                                Perubahan</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- Tombol Hapus -->
                                                        <button data-toggle="modal"
                                                            data-target="#modalDelete<?= $rows->id; ?>"
                                                            class="btn btn-danger mr-2">
                                                            <i class="fa fa-trash"></i> Hapus
                                                        </button>

                                                        <!-- Modal Konfirmasi Hapus -->
                                                        <div class="modal fade" id="modalDelete<?= $rows->id; ?>"
                                                            tabindex="-1" role="dialog"
                                                            aria-labelledby="modalLabel<?= $rows->id; ?>"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered"
                                                                role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="modalLabel<?= $rows->id; ?>">Konfirmasi
                                                                            Hapus</h5>
                                                                        <button type="button" class="close"
                                                                            data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        Apakah Anda yakin ingin menghapus data
                                                                        SOP/Panduan berjudul "<?= $rows->title; ?>"?
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-dismiss="modal">Batal</button>
                                                                        <a href="<?= base_url('admin/delete_soppanduan/' . $rows->id); ?>"
                                                                            class="btn btn-danger">Hapus</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- Modal for Reset (Example) -->
                                                <div class="modal fade" id="modalShow<?= $rows->id; ?>" tabindex="-1"
                                                    role="dialog" aria-labelledby="modalTitle<?= $rows->id; ?>"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title"
                                                                    id="modalTitle<?= $rows->id; ?>">Reset Confirmation
                                                                </h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                Are you sure you want to reset data for
                                                                <?= $rows->title; ?>?
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">Cancel</button>
                                                                <a href="<?= base_url('admin/reset_soppanduan/' . $rows->id); ?>"
                                                                    class="btn btn-danger">Reset</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php } ?>
                                            </tbody>




                                        </table>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->


                </div>
                <!-- /.container-fluid -->

                </div>
                <!-- End of Main Content -->

                <!-- Modal Add New Product -->
                <div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Tambah SOP / Panduan</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>

                            </div>

                            <form method="post" action="<?php echo base_url('admin/create_soppanduan');?>">
                                <div class="modal-body">



                                    <div class="row">
                                        <div class="col-lg">

                                            <div class="form-group">

                                                <label for="cstm">Nama :</label>
                                                <input type="text" name="title" id="title" class="form-control">

                                            </div>

                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-lg">

                                            <div class="form-group">

                                                <label for="cstm">Deskripsi</label>
                                                <textarea type="text" name="description"
                                                    class="form-control"></textarea>

                                            </div>

                                        </div>
                                    </div>

                                   <div class="row">
                                        <div class="col-lg">
                                            <div class="form-group">
                                                <label for="category">Category</label>
                                                <select name="category" class="form-control" required>
                                                    <option value="1">SOP</option>
                                                    <option value="2">Panduan</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg">

                                            <div class="form-group">


                                                <label for="cstm">Link (tempel link google drive)</label>
                                                <input type="text" class="form-control alamat" name="link" rows="5"
                                                    id="link">


                                            </div>

                                        </div>
                                    </div>




                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary btn-mitra">Save</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
