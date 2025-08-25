<?php

// Munculkan / Pilih sebuah kolom dari tabel users(database)
$queryTransOrder = mysqli_query($koneksi, "SELECT customer.customer_name, trans_order.* FROM trans_order LEFT JOIN customer ON customer.id = trans_order.id_customer ORDER BY id DESC");
//untuk menjadikan hasil query(data dari queryTransOrder) = menjadi sebuah data objek
//Delete 
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $delete = mysqli_query($koneksi, "DELETE FROM trans_order WHERE id = '$id'");
    header("Location:?pg=trans-order&hapus=berhasil");
}
?>


<div class="row">
    <div class="col-sm-12">
        <div class="card mt-5">
            <div class="card-header">Transaksi Laundry</div>
            <div class="card-body">
                <?php if (isset($_GET['hapus'])) : ?>
                    <div class="alert alert-success" role="alert">
                        Data berhasil Di hapus
                    </div>
                <?php endif; ?>
                <div align="right" class="mb-3">
                    <a href="?pg=tambah-trans" class="btn btn-primary">Tambah</a>
                </div>
                <div class="table">
                    <table class="table table-responsive table-bordered">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>No Invoice</th>
                                <th>Nama Pelanggan</th>
                                <th>Tanggal Laundry</th>
                                <th>Tanggal Pengembalian</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            include 'content/helper.php';
                            while ($row_trans = mysqli_fetch_assoc($queryTransOrder)) { ?>
                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td><?php echo $row_trans['order_code'] ?></td>
                                    <td><?php echo $row_trans['customer_name'] ?></td>
                                    <td><?php echo $row_trans['order_date'] ?></td>
                                    <td><?php echo $row_trans['order_end'] ?></td>
                                    <td>
                                        <?php
                                        switch ($row_trans['status']) {
                                            case '1':
                                                $badge = "<span class='badge bg-success'>sudah dikembalikan</span>";
                                                break;
                                            default:
                                                $badge = "<span class='badge bg-warning '>baru</span>";
                                                break;
                                        }
                                        echo $badge;
                                        ?>
                                    </td>
                                    <td>
                                        <a href="?pg=tambah-trans&detail=<?php echo $row_trans['id'] ?>">
                                            <span class=" btn btn-primary">Edit</span>
                                        </a> |
                                        <a target="_blank" href="?pg=print&id=<?php echo $row_trans['id'] ?>">
                                            <span class=" btn btn-success">Print</span>
                                        </a> |
                                        <a onclick="return confirm('Apakah antum yakin akan menghapus data ini??')" href="?pg=trans-order&delete=<?php echo $row_trans['id'] ?>">
                                            <span class=" btn btn-danger">hapus</span>
                                        </a>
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