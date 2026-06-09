<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>From Tambah Barang</title>
</head>
<body>
     <header>
        <h3>From Tambah Barang</h3>
    </header>
    <form action="proses-tambah-barang.php"method="post">
        <fieldset>
            <p>
                <label for="kode">Kode Barang: </label>
                <input type="text" name="kode" placehorde="kode barang" />
            </p>
            <p>
                <label for="kode">Nama Barang: </label>
                <input type="text" name="nama" placehorde="nama barang" />
            </p>
            <p>
                <label for="kode">Merk Barang: </label>
                <input type="text" name="merk" placehorde="merk barang" />
            </p>
            <p>
                <label for="kode"> Harga Barang: </label>
                <input type="number" name="harga" placehorde="harga barang" />
            </p>
            <p>
                <label for="kode">Jumlah Barang: </label>
                <input type="number" name="jumlah" placehorde="jumlah barang" />
            </p>
            <p>
                <input type="submit" value="Tambah" name="tambah">
            </p>
       </fieldset>
  </from>
</body>
</html>