<?php

// Sort $bogor array based on 'no_kandang'

usort($bogor, function ($a, $b) {

    return $a['no_kandang'] <=> $b['no_kandang'];

});

?>



<style>
.btn-warning {

    background-color: #fbb600;

    border: #fbb600;

}
</style>

<div class="container-fluid mt-3 text-center " style="line-height:15px;max-width:600px;">

    <div class="row d-flex align-items-center">

        <div class="col">

            <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">

        </div>



    </div>

</div>

<div class="container" style="max-width: max-content;">

    <div class="button-container mt-3 mb-3" style="text-align: center;">



        <div class="input-group rounded">

            <input type="search" id="search-input" class="form-control rounded" placeholder="Cari" aria-label="Search"
                aria-describedby="search-addon" onkeyup="searchTable()" />

            <span class="input-group-text border-0" id="search-addon">

                <i class="fas fa-search"></i>

            </span>

        </div>



        <a style="text-decoration:none;" href="<?= base_url('mapkandang'); ?>">

            <button class="btn btn-block btn-success mt-3"> <i class="fas fa-arrow-left "></i>

                Beranda</button>

        </a>

        <!-- Keterangan warna untuk status produk -->
        <div class="status-keterangan mt-2">
            <span class="badge bg-success text-white">Sold</span>
            <span class="badge bg-warning text-white">Ready</span>
            <span class="badge bg-secondary text-white">Kosong</span>
        </div>

    </div>



    <hr>



    <div class="table-responsive" style="overflow-x:auto;">


        <div class="d-flex" style="flex-wrap: nowrap;">

            <div class="col-lg-4 col-md-7">

                <div class="table-responsive-xl">

                    <table class="table" style="text-align:justify">

                        <thead class="table-dark" style="border-radius:3%">

                            <tr>

                                <th colspan="2" class="text-center">Nusa 1</th>

                            </tr>

                        </thead>

                        <tbody style="background-color:transparent !important">

                            <tr>

                                <!-- Left Column (1-12) -->

                                <td class="text-right" id="left-column">

                                    <?php for ($i = 1; $i <= 12; $i++): ?>

                                    <span style="margin-right: 5px;"><?php echo $i; ?></span>

                                    <?php

                            // Find matching product

                            $product = null;

                            foreach ($bogor as $item) {

                                if ($item['no_kandang'] == $i) {

                                    $product = $item;

                                    break;

                                }

                            }

                        ?>

                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>



                                    <br>

                                    <?php endfor; ?>

                                </td>



                                <!-- Right Column (13-28) -->

                                <td class="text-right" id="right-column">

                                    <?php for ($i = 13; $i <= 28; $i++): ?>

                                    <span style="margin-right: 5px;"><?php echo $i; ?></span>

                                    <?php

                            // Find matching product

                            $product = null;

                            foreach ($bogor as $item) {

                                if ($item['no_kandang'] == $i) {

                                    $product = $item;

                                    break;

                                }

                            }

                        ?>

                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>



                                    <br>

                                    <?php endfor; ?>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>







            <div class="col-lg-4 col-md-7" style="margin-right:24%">
                <div class=" table-responsive-xl">
                    <table class="table" style="text-align:justify">
                        <thead class="table-dark" style="border-radius:3%">
                            <tr>
                                <th colspan="7" class="text-center">Nusa 2</th>
                            </tr>
                        </thead>
                        <tbody style="background-color:transparent !important">
                            <tr>
                                <!-- Original Left Column (29-49) -->
                                <td class="text1" id="text1">
                                    <?php for ($i = 29; $i <= 49; $i++): ?>
                                    <span style="margin-right: 5px;"><?php echo $i; ?></span>
                                    <?php
                        $product = null;
                        foreach ($bogor as $item) {
                            if ($item['no_kandang'] == $i) {
                                $product = $item;
                                break;
                            }
                        }
                        ?>
                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>


                                    <br>
                                    <?php endfor; ?>
                                </td>

                                <!-- Original Right Column (50-70) -->
                                <td class="text2" id="text2">
                                    <?php for ($i = 50; $i <= 70; $i++): ?>
                                    <span style="margin-right: 5px;"><?php echo $i; ?></span>
                                    <?php
                        $product = null;
                        foreach ($bogor as $item) {
                            if ($item['no_kandang'] == $i) {
                                $product = $item;
                                break;
                            }
                        }
                        ?>
                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>


                                    <br>
                                    <?php endfor; ?>
                                </td>

                                <!-- New Column 3 (71-91) -->
                                <td class="text3" id="text3">
                                    <?php for ($i = 71; $i <= 91; $i++): ?>
                                    <span style="margin-right: 5px;"><?php echo $i; ?></span>
                                    <?php
                        $product = null;
                        foreach ($bogor as $item) {
                            if ($item['no_kandang'] == $i) {
                                $product = $item;
                                break;
                            }
                        }
                        ?>
                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>


                                    <br>
                                    <?php endfor; ?>
                                </td>

                                <!-- New Column 4 (92-112) -->
                                <td class="text4" id="text4">
                                    <?php for ($i = 92; $i <= 113; $i++): ?>
                                    <span style="margin-right: 5px;"><?php echo $i; ?></span>
                                    <?php
                        $product = null;
                        foreach ($bogor as $item) {
                            if ($item['no_kandang'] == $i) {
                                $product = $item;
                                break;
                            }
                        }
                        ?>
                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>


                                    <br>
                                    <?php endfor; ?>
                                </td>

                                <!-- New Column 5 (113-133) -->
                                <td class="text5" id="text5">
                                    <?php for ($i = 114; $i <= 135; $i++): ?>
                                    <span style="margin-right: 5px;"><?php echo $i; ?></span>
                                    <?php
                        $product = null;
                        foreach ($bogor as $item) {
                            if ($item['no_kandang'] == $i) {
                                $product = $item;
                                break;
                            }
                        }
                        ?>
                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>


                                    <br>
                                    <?php endfor; ?>
                                </td>

                                <!-- New Column 6 (134-154) -->
                                <td class="text6" id="text6">
                                    <?php for ($i = 136; $i <= 147; $i++): ?>
                                    <span style="margin-right: 5px;"><?php echo $i; ?></span>
                                    <?php
                        $product = null;
                        foreach ($bogor as $item) {
                            if ($item['no_kandang'] == $i) {
                                $product = $item;
                                break;
                            }
                        }
                        ?>
                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>


                                    <br>
                                    <?php endfor; ?>
                                </td>

                                <!-- New Column 7 (155-175) -->
                                <td class="text7" id="text7">
                                    <?php for ($i = 148; $i <= 159; $i++): ?>
                                    <span style="margin-right: 5px;"><?php echo $i; ?></span>
                                    <?php
                        $product = null;
                        foreach ($bogor as $item) {
                            if ($item['no_kandang'] == $i) {
                                $product = $item;
                                break;
                            }
                        }
                        ?>
                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>


                                    <br>
                                    <?php endfor; ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>






            <div class="col-lg-5">

                <div class="table-responsive-xl">

                    <table class="table">

                        <thead class="table-dark">

                            <tr>

                                <th colspan="4" class="text-center">Nusa 3</th>

                            </tr>

                        </thead>

                        <tbody style="background-color:transparent !important">

                            <tr>

                                <!-- Kolom kiri (29-58) -->

                                <td class="text-right" id="left-column1">

                                    <?php for ($i = 160; $i <= 189; $i++): ?>

                                    <span><?php echo $i; ?></span>

                                    <?php

                // Find matching product

                $product = null;

                foreach ($bogor as $item) {

                    if ($item['no_kandang'] == $i) {

                        $product = $item;

                        break;

                    }

                }

                ?>

                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>



                                    <br>

                                    <?php endfor; ?>

                                </td>



                                <!-- Kolom tengah (59-88) -->

                                <td class="text-right" id="middle-column">

                                    <?php for ($i = 190; $i <= 219; $i++): ?>

                                    <span><?php echo $i; ?></span>

                                    <?php

                // Find matching product

                $product = null;

                foreach ($bogor as $item) {

                    if ($item['no_kandang'] == $i) {

                        $product = $item;

                        break;

                    }

                }

                ?>

                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>



                                    <br>

                                    <?php endfor; ?>

                                </td>



                                <!-- Kolom kanan (89-118) -->

                                <td class="text-right" id="right-column1">

                                    <?php for ($i = 220; $i <= 249; $i++): ?>

                                    <span><?php echo $i; ?></span>

                                    <?php

                // Find matching product

                $product = null;

                foreach ($bogor as $item) {

                    if ($item['no_kandang'] == $i) {

                        $product = $item;

                        break;

                    }

                }

                ?>

                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>



                                    <br>

                                    <?php endfor; ?>

                                </td>

                            </tr>

                        </tbody>



                    </table>

                </div>

            </div>





            <div class="col-lg-4 col-md-7">

                <div class="table-responsive-xl">

                    <table class="table">

                        <thead class="table-dark">

                            <tr>

                                <th colspan="4" class="text-center">Nusa 4</th>

                            </tr>

                        </thead>

                        <tbody style="background-color:transparent !important">

                            <!-- Kolom kiri (119-142) -->

                            <tr>

                                <td class="text-right" id="left-column3">

                                    <?php for ($i = 250; $i <= 273; $i++): ?>

                                    <span><?php echo $i; ?></span>

                                    <?php

                // Find matching product

                $product = null;

                foreach ($bogor as $item) {

                    if ($item['no_kandang'] == $i) {

                        $product = $item;

                        break;

                    }

                }

                ?>

                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>



                                    <br>

                                    <?php endfor; ?>

                                </td>



                                <!-- Kolom kanan (143-166) -->

                                <td class="text-right" id="right-column3">

                                    <?php for ($i = 274; $i <= 297; $i++): ?>

                                    <span><?php echo $i; ?></span>

                                    <?php

                // Find matching product

                $product = null;

                foreach ($bogor as $item) {

                    if ($item['no_kandang'] == $i) {

                        $product = $item;

                        break;

                    }

                }

                ?>

                                    <button
                                        class="btn <?= $product ? ($product['status_produk'] == 1 ? 'btn-success' : 'btn-warning') : 'btn-secondary'; ?> ms-2 mb-2"
                                        data-toggle="modal"
                                        data-target="#modalShow<?= $product ? $product['id_product'] : '-'; ?>"
                                        data-kode="<?= $product ? $product['kode_unik'] : '-'; ?>">



                                        <!-- Menampilkan kode_unik dan kode_suratjalan, jika kode_suratjalan kosong tampilkan '-' -->
                                        <?= $product ? $product['kode_unik'] . ' | ' . $product['kode_suratjalan'] : 'Kosong'; ?>

                                    </button>



                                    <br>

                                    <?php endfor; ?>

                                </td>

                            </tr>

                        </tbody>





                    </table>

                </div>

            </div>



        </div>

    </div>







</div>



</div>



<div style="max-width:600px;" class="container">

    <div class="row mt-4">
        <div class="col">

            <a style="text-decoration:none;" href="<?= base_url('mapkandang'); ?>">
                <button class="btn btn-block btn-success"> <i class="fas fa-arrow-left "></i> Beranda</button>
            </a>

        </div>
    </div>



    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col">

            <div style="background:white;border-radius:10px;" class="card o-hidden px-3 py-3 shadow mt-4">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="table-responsive text-nowrap">
                        <table id="table1" class="table table-sm table-bordered table-striped " style="width:100%;">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="text-center">Kode Unik</th>
                                    <th class="text-center">Nomor</th>
                                    <th class="text-center">Posisi</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                $count = 0;  
                                foreach($bogor as $key => $rows){ 
                                $count++;
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $count; ?></td>
                                    <td class="text-center"><?= $rows['kode_unik'] ?> </td>

                                    <td class="text-center"><?php echo "KD".$rows['no_kandang'] ?></td>
                                    <td class="text-center">
                                        <?php 
                                    
                                        if ($rows['no_kandang'] < 29) {
                                            echo "Nusa1";
                                        } else if ($rows['no_kandang'] < 166) {
                                            echo "Nusa2";
                                        } else if ($rows['no_kandang'] < 214) {
                                            echo "Nusa3";
                                        } else if ($rows['no_kandang'] < 304) {
                                            echo "Nusa4";
                                        } else if ($rows['no_kandang'] < 352) {
                                            echo "Nusa5";
                                        } else if ($rows['no_kandang'] < 432) {
                                            echo "Nusa6 Rayon 1";
                                        } else if ($rows['no_kandang'] < 496) {
                                            echo "Nusa6 Rayon 2";
                                        }
                                    ?>
                                    </td>

                                    <td>
                                        <?php 
                                    
                                    if ($rows['status_produk'] == 1) {
                                        echo "Sold";
                                    } else if ($rows['status_produk'] == 2) {
                                        echo "Ready";
                                    }
                                ?>

                                    </td>

                                    <td class="text-center">

                                        <?php
                            
                                        if ($mapkandang == null) {
                                        echo "";
                                        
                                        } else {

                                            echo "<a href='".site_url('mapkandang/edit/'.$rows['kode_unik'])."' class='btn btn-sm btn-primary'><i class='fas fa-edit'></i> Edit</a>";

                                        }

                                    ?>
                                        <button data-toggle="modal" data-target="#modalShow<?= $rows['id_product'];?>"
                                            class="btn btn-sm btn-success mr-2">
                                            <span class="fas fa-eye"></span> Detail
                                        </button>

                                    </td>



                                </tr>

                                <?php } ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4 mb-4">
        <div class="col-6">

            <a style="text-decoration:none;color:gray;" href="https://wa.me/6281545842432">

                <div style="background:white;border-radius:10px;" class="px-3 py-2 shadow">

                    <div class="row align-items-center">
                        <div class="col-4 text-center ">
                            <i style="font-size:40px;" class="fab fa-whatsapp text-success"></i>
                        </div>
                        <div style="line-height:17px;" class="col-8">
                            <span class="small">Whatsapp nusaQu</span>
                        </div>

                    </div>
            </a>

        </div>
    </div>
    <div class="col-6">
        <a style="text-decoration:none;color:gray;" href="https://nusasentosafarm.com/">

            <div style="background:white;border-radius:10px;" class="px-3 py-2 shadow">

                <div class="row align-items-center">
                    <div class="col-4 text-center ">
                        <i style="font-size:40px;" class="fas fa-pager text-info"></i>
                    </div>
                    <div style="line-height:17px;" class="col-8">
                        <span class="small">nusaqu.id</span>

                    </div>

                </div>

            </div>
    </div>
    </a>
</div>


</div>

<?php foreach($bogor as $key => $rows) { ?>
<div id="modalShow<?= $rows['id_product'] ?>" class="modal fade" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Detail Sapi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body mb-3">

                <div class="row">
                    <div class="col">
                        <div style="border-radius:15px;" class="card shadow">

                            <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img style="border-radius:15px;" class="card-img-top"
                                            src="<?= base_url('assets/img/fotoproduct/' . $rows['foto1'])?>"
                                            alt="Card image cap">
                                    </div>
                                    <div class="carousel-item">
                                        <img style="border-radius:15px;" class="card-img-top"
                                            src="<?= base_url('assets/img/fotoproduct/' . $rows['foto2'])?>"
                                            alt="Card image cap">
                                    </div>
                                    <div class="carousel-item">
                                        <img style="border-radius:15px;" class="card-img-top"
                                            src="<?= base_url('assets/img/fotoproduct/' . $rows['foto3'])?>"
                                            alt="Card image cap">
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col">
                        <div style="border-radius:15px;" class="card shadow">
                            <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                                <b>Data</b>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        Kode Unik
                                    </div>
                                    <div class="col">
                                        <?php echo $rows['kode_unik'] ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">
                                        Nama
                                    </div>
                                    <div class="col">
                                        <?php if ($rows['nama_produk'] == Null) {

                            echo "Belum Ada";

                            } else {

                            echo $rows['nama_produk'];

                            } 
                            ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">
                                        Jenis Produk
                                    </div>
                                    <div class="col">
                                        <?php echo $rows['jenis_produk'] ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">
                                        Kategori
                                    </div>
                                    <div class="col">
                                        <?php if ( $rows['kategori'] == 1) {
                                         echo  "Premium";
                                     } elseif ($rows['kategori'] == 2) {
                                         echo "Medium";
                                     } elseif ($rows['kategori'] == 3) {
                                        echo "Ekonomis";
                                     } else {
                                         echo "Belum";
                                     } ?>
                                    </div>
                                </div>


                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">
                                        Bobot
                                    </div>
                                    <div class="col">
                                        <?php echo $rows['bobot']." Kg"; ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">
                                        Harga
                                    </div>
                                    <div class="col">
                                        <?php  echo "Rp " . number_format($rows['harga_jual'], 0, ",", "."); ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">
                                        Status
                                    </div>
                                    <div class="col">
                                        <?php if ( $rows['status_produk'] == 1) {
                                         echo  "Sold";
                                     } elseif ($rows['status_produk'] == 2) {
                                         echo "Ready";
                                     } else {
                                         echo "Tidak Ada";
                                     } ?>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div style="border-radius:15px;" class="card shadow mt-3">
                            <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                                <b>Deskripsi</b>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <?php echo $rows['deskripsi_produk'] ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</div>
<?php } ?>



<div class="modal fade" id="logoutModalmk" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">

    <div class="modal-dialog  modal-dialog-centered" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="exampleModalLabel">Keluar Aplikasi ?</h5>

                <button class="close" type="button" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">×</span>

                </button>

            </div>

            <div class="modal-body">Klik Logout Untuk Keluar Aplikasi</div>

            <div class="modal-footer">

                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>

                <a style="background:orange;color:white;" class="btn btn-primary"
                    href="<?= base_url('auth/logoutmapkandang');?>">Logout</a>

            </div>

        </div>

    </div>

</div>





<script>
function searchTable() {

    const input = document.getElementById('search-input').value.toLowerCase();

    const leftColumn = document.getElementById('left-column');

    const middleColumn = document.getElementById('middle-column');
    const text11 = document.getElementById('text1');
    const text21 = document.getElementById('text2');
    const text31 = document.getElementById('text3');
    const text41 = document.getElementById('text4');
    const text51 = document.getElementById('text5');
    const text61 = document.getElementById('text6');
    const text71 = document.getElementById('text7');


    const rightColumn = document.getElementById('right-column');

    const leftColumn1 = document.getElementById('left-column1');


    const leftColumn3 = document.getElementById('left-column3');



    const rightColumn1 = document.getElementById('right-column1');


    const rightColumn3 = document.getElementById('right-column3');



    const buttonsLeft = leftColumn.getElementsByTagName('button');

    const buttonsMiddle = middleColumn.getElementsByTagName('button');

    const buttonsRight = rightColumn.getElementsByTagName('button');


    const buttonstext11 = text11.getElementsByTagName('button');
    const buttonstext21 = text21.getElementsByTagName('button');
    const buttonstext31 = text31.getElementsByTagName('button');
    const buttonstext41 = text41.getElementsByTagName('button');
    const buttonstext51 = text51.getElementsByTagName('button');
    const buttonstext61 = text61.getElementsByTagName('button');
    const buttonstext71 = text71.getElementsByTagName('button');



    const buttonsLeft1 = leftColumn1.getElementsByTagName('button');


    const buttonsLeft3 = leftColumn3.getElementsByTagName('button');



    const buttonsRight1 = rightColumn1.getElementsByTagName('button');


    const buttonsRight3 = rightColumn3.getElementsByTagName('button');



    // If the input is empty, reset all buttons to btn-secondary

    if (input === '') {

        resetButtons(buttonsLeft);
        resetButtons(buttonstext71);
        resetButtons(buttonstext11);
        resetButtons(buttonstext21);
        resetButtons(buttonstext31);
        resetButtons(buttonstext41);
        resetButtons(buttonstext51);
        resetButtons(buttonstext61);

        resetButtons(buttonsLeft1);


        resetButtons(buttonsLeft3);

        resetButtons(buttonsMiddle);

        resetButtons(buttonsRight);

        resetButtons(buttonsRight1);


        resetButtons(buttonsRight3);

        return; // Exit the function early

    }



    let foundMatch = false; // Track if a match is found



    // Function to filter buttons

    const filterButtons = (buttons) => {

        for (let button of buttons) {

            const kode = button.getAttribute('data-kode').toLowerCase();

            if (kode.includes(input)) {

                button.style.display = ''; // Show button

                button.classList.add('bg-primary', 'text-white'); // Add blue background and white text

                button.classList.remove('btn-secondary'); // Remove secondary color

                if (!foundMatch) {

                    button.scrollIntoView({

                        behavior: 'smooth',

                        block: 'center'

                    }); // Scroll to first match

                    foundMatch = true; // Set match found to true

                }

            } else {

                button.style.display = ''; // Ensure the button is shown

                button.classList.remove('bg-primary', 'text-white'); // Remove highlighting

                button.classList.add('btn-secondary'); // Reset to secondary color

            }

        }

    };



    // Reset button styles

    function resetButtons(buttons) {

        for (let button of buttons) {

            button.style.display = ''; // Ensure all buttons are visible

            button.classList.remove('bg-primary', 'text-white'); // Remove highlighting

            button.classList.add('btn-secondary'); // Reset to secondary color

        }

    }



    // Filter all columns

    filterButtons(buttonsLeft);
    filterButtons(buttonstext11);
    filterButtons(buttonstext21);
    filterButtons(buttonstext31);
    filterButtons(buttonstext41);
    filterButtons(buttonstext51);
    filterButtons(buttonstext61);
    filterButtons(buttonstext71);
    filterButtons(buttonsLeft1);


    filterButtons(buttonsLeft3);

    filterButtons(buttonsMiddle);

    filterButtons(buttonsRight);

    filterButtons(buttonsRight1);


    filterButtons(buttonsRight3);

}
</script>

<script>
// Initialization for ES Users

import {

    Input,

    Ripple,

    initMDB,

} from "mdb-ui-kit";



initMDB({

    Input,

    Ripple







});
</script>
