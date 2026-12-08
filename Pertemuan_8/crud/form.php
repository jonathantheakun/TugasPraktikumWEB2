<?php
require_once '../controller/book.php';

$bookController = new Book();
$book = null;
$id = isset($_GET['id']) ? $_GET['id'] : '';

// Ambil data lama jika sedang mode EDIT
if ($id) {
    $book = $bookController->getBookById($id);
}

// Tangkap perintah SIMPAN (Tambah / Edit)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!empty($_POST['id'])) {
        $bookController->updateBook($_POST['id'], $_POST);
    } else {
        $bookController->addBook($_POST);
    }
    // Kembali ke index.php (keluar dari folder crud)
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Buku</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f8f9fa; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold;}
        input[type="text"], input[type="number"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;}
        .btn { padding: 10px 15px; text-decoration: none; color: white; border-radius: 4px; border: none; cursor: pointer; font-size: 14px;}
        .btn-save { background-color: #007bff; }
        .btn-back { background-color: #6c757d; display: inline-block; margin-left: 10px; }
        .preview-img { max-width: 120px; margin-top: 10px; border-radius: 4px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="container">
        <h2><?= $book ? 'Edit Data Buku' : 'Tambah Buku Baru' ?></h2>
        
        <!-- Action dikosongkan agar form submit ke halaman ini sendiri -->
        <form method="POST" action="" enctype="multipart/form-data">
            <!-- Input hidden untuk ID (jika mode edit) -->
            <input type="hidden" name="id" value="<?= $book ? $book['id'] : '' ?>">

            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" required value="<?= $book ? htmlspecialchars($book['judul']) : '' ?>">
            </div>
            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" required value="<?= $book ? htmlspecialchars($book['penulis']) : '' ?>">
            </div>
            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="stok" required min="0" value="<?= $book ? htmlspecialchars($book['stok']) : '' ?>">
            </div>
            <div class="form-group">
                <label>Edisi Buku</label>
                <input type="text" name="edisi" required value="<?= $book ? htmlspecialchars($book['edisi']) : '' ?>">
            </div>
            <div class="form-group">
                <label>Cover Buku (Gambar)</label>
                <input type="file" name="cover" accept="image/*" <?= $book ? '' : 'required' ?>>
                
                <?php if($book && $book['cover']): ?>
                    <br>
                    <small>Cover saat ini:</small><br>
                    <!-- Path gambar naik 1 folder ke images -->
                    <img src="../images/<?= $book['cover'] ?>" class="preview-img" alt="Cover">
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn btn-save">Simpan Data</button>
            <a href="../index.php" class="btn btn-back">Kembali</a>
        </form>
    </div>
</body>
</html>