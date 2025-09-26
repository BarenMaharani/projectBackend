<?php
require_once "form.php";
$form = new Form();
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Tambah Produk Cafe</title>
</head>
<body>
    <h2>Tambah Produk</h2>
    <form method="POST" action="process_form.php">
        <?php
        $form->input('text', 'name', 'Nama Produk');
        $form->input('select', 'type', 'Tipe', '', ['Makanan', 'Minuman']);
        $form->input('text', 'price', 'Harga');
        $form->input('textarea', 'description', 'Deskripsi');
        $form->input('radio', 'category', 'Kategori', '', ['Makanan Berat', 'Makanan Ringan', 'Kopi', 'Non-kopi']);
        $form->input('checkbox', 'is_available', 'Tersedia', '', ['Ya', 'tidak']);
        ?>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>