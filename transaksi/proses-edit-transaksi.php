<?php 
include("../koneksi.php");

if(isset($_POST['simpan'])) {
    $kodeb = $_POST['kode_transaksi'];
    $kode = $_POST['kode_brg'];
    $nama = $_POST['nama_brg'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $total = $_POST['total_bayar'];
    $tgl = $_POST['tanggal'];

    $sql = "UPDATE transaksi SET kode_brg='$kode', nama_brg='$nama', harga='$harga', jumlah='$jumlah', total_bayar='$total', tanggal='$tgl'  WHERE kode_transaksi='$kodeb'";
    $query = mysqli_query($db, $sql);

    if($query) {
        header('Location: data-transaksi.php?status=sukses');
    }else{
        header('Location: data-transaksi.php?status=gagal');
    }
}else{
    die("Akses dilarang...!");
}

?>