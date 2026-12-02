<h5 class="mb-3">Riwayat Pembayaran Customer</h5>

<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>No Pembayaran</th>
            <th>Tanggal</th>
            <th>Jumlah</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pembayaran as $p): ?>
        <tr>
            <td><?= $p->no_pembayaran ?></td>
            <td><?= date('d-m-Y', strtotime($p->tgl_pembayaran)) ?></td>
            <td>Rp <?= number_format($p->jumlah) ?></td>
            <td>
                <?= $p->status == 1
                    ? '<span class="badge badge-success">Lunas</span>'
                    : '<span class="badge badge-warning">Pending</span>' ?>
            </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>
