<!-- Begin Page Content -->
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
    </div>

    <div class="row">
        <div class="col-xl col-lg">

            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <a href="<?= base_url('admin/product_add') ?>" class="btn btn-primary">
                        Tambah Produk
                    </a>
                </div>

                <div class="card-body">

                    <div class="table-responsive text-nowrap">

                        <table id="tableProduct" class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Unik</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                    <th>Bobot</th>
                                    <th>Posisi</th>
                                    <th>Harga Jual</th>
                                    <th>Pembeli</th>
                                    <th>Alamat Kirim</th>
                                    <th>Surat Jalan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody></tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>
    </div>

</div>
<!-- /.container-fluid -->


<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


<script>

let no = 0; // counter nomor urut

$('#tableProduct').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
        url: '<?= base_url("product/get_product2") ?>',
        type: 'GET',
        data: function(d) {
            no = d.start; // simpan posisi start untuk nomor urut
        }
    },
    columns: [
        {
            data: null,
            orderable: false,
            searchable: false,
            render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            }
        },
        { data: 'kode_unik' },
        { data: 'jenis_produk' },
        { data: 'status_produk' },
        { data: 'bobot' },
        { data: 'posisi' },
        { data: 'harga_jual' },
        { data: 'pembeli' },
        { data: 'alamat', orderable: false },
        { data: 'surat_jalan', orderable: false },
        { data: 'action', orderable: false, searchable: false }
    ],
    order: [[1, 'asc']], // default sort by kolom kode_unik
    language: {
        processing:  "Memuat data...",
        search:      "Cari:",
        lengthMenu:  "Tampilkan _MENU_ data",
        info:        "Menampilkan _START_ - _END_ dari _TOTAL_ data",
        infoEmpty:   "Tidak ada data",
        zeroRecords: "Data tidak ditemukan",
        paginate: {
            previous: "Sebelumnya",
            next:     "Berikutnya"
        }
    }
});

</script>