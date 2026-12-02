                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>

                    </div>

                    <!-- Content Row -->

                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl col-lg">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div class="card-header">
                                    <a href="<?= base_url('admin/tambah_pengiriman') ?>" class="btn btn-primary">Tambah
                                        Pengiriman</a>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                    <div class="table-responsive text-nowrap">
                                        <table id="table1" class="table table-striped table-bordered">

                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Surat Jalan</th>
                                                    <th>Nama Customer</th>
                                                    <th>Kode Hewan</th>
                                                    <th>Driver</th>
                                                    <th>Status</th>

                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php $i = 1; ?>
                                                <?php foreach ($pengiriman as $p) : ?>
                                                <tr>
                                                    <td><?= $i; ?></td>
                                                    <td><?= $p['kode_suratjalan']; ?></td>
                                                    <td>
                                                            <?php
                                                                // We need to get the product details for each shipment
                                                                // First, let's get the items in the surat jalan
                                                                $items = $this->admin_model->sapisj($p['kode_suratjalan'])->result_array();
                                                                $customer_names = [];
                                                                
                                                                // Loop through items to get customer names
                                                                foreach ($items as $item) {
                                                                    $id_product = $item['id_product'];
                                                                    $queryproduk = "SELECT customer.nama_customer
                                                                                    FROM customer 
                                                                                    JOIN pemesanan ON customer.id_customer = pemesanan.id_customer
                                                                                    JOIN item_product ON pemesanan.invoice = item_product.invoice
                                                                                    WHERE item_product.id_product = $id_product";
                                                                                    
                                                                    $cssapi = $this->db->query($queryproduk)->row_array();
                                                                    
                                                                    if ($cssapi && isset($cssapi['nama_customer'])) {
                                                                        $customer_names[] = $cssapi['nama_customer'];
                                                                    }
                                                                }
                                                                
                                                                // Display customer names (unique ones only)
                                                                echo implode(', ', array_unique($customer_names));
                                                                
                                                            ?>
                                                    </td>
                                                  
        
                                                    <td>
                                                        <?php
            // Display unique codes
            $kode_uniks = [];
            foreach ($items as $item) {
                $kode_uniks[] = $item['kode_unik'];
            }
            echo implode(', ', array_unique($kode_uniks));
            ?>
                                                    </td>
                                                    <td><?= $p['kode_driver']; ?> <?= $p['nama_driver']; ?></td>
                                                   

                                                    <td>
                                                        <?php
// Status display
if (!isset($p['statussj']) || $p['statussj'] == null) {
    echo "<span class='bg-danger text-light'> Belum Ada Surat jalan </span>";
} else {
    if ($p['statussj'] == 1) {
        echo "<span class='bg-primary text-light'> Persiapan Dikirim </span>";
    } else if ($p['statussj'] == 2) {
        echo "<span class='bg-info text-light'> Proses kirim </span>";
    } else if ($p['statussj'] == 3) {
        echo "<span class='bg-success text-light'> Terkirim </span>";
    } else {
        echo "<span class='bg-warning text-dark'> Sudah Ada Surat Jalan </span>";
    }
}
?>
                                                    </td>
                                                    <td>
                                                        <a href="<?= base_url('admin/detailpengiriman/') . $p['kode_suratjalan']; ?>"
                                                            class="btn btn-small btn-success">
                                                            <i class="fas fa-info-circle"></i> Detail
                                                        </a>
                                                    </td>

                                                </tr>
                                                <?php $i++; ?>
                                                <?php endforeach; ?>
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