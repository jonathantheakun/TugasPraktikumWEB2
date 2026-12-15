<?php
require_once 'auth/session.php';
require_once 'controller/book.php';

$session = new Session();
$bookController = new Book();

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $bookController->deleteBook($id);
    header("Location: index.php");
    exit;
}

$books = $bookController->getAllBooks();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan CRUD</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f8f9fa; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; vertical-align: middle; }
        th { background-color: #343a40; color: white; }
        .btn { padding: 8px 12px; text-decoration: none; color: white; border-radius: 4px; display: inline-block; font-size: 14px; border: none; cursor: pointer; }
        .btn-add { background-color: #28a745; }
        .btn-edit { background-color: #ffc107; color: black; }
        .btn-delete { background-color: #dc3545; }
        .btn-logout { background-color: #333; }
        .cover-img { width: 70px; height: auto; border-radius: 4px; object-fit: cover; }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <h2>Daftar Buku Perpustakaan</h2>
            <div>
                <span>Halo, <?= htmlspecialchars($session->login_user) ?></span>
                <form method="POST" style="display:inline;">
                    <button type="submit" name="logout" class="btn btn-logout">Logout</button>
                </form>
            </div>
        </div>

        <a href="crud/form.php" class="btn btn-add">+ Tambah Buku</a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Cover</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Edisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($books)): ?>
                    <tr><td colspan="7" style="text-align:center;">Belum ada data buku.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($books as $book): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <?php if ($book['cover']): ?>
                                <img src="images/<?= $book['cover'] ?>" class="cover-img" alt="Cover">
                            <?php else: ?>
                                <span style="color: #999; font-size: 12px;">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($book['judul']) ?></td>
                        <td><?= htmlspecialchars($book['penulis']) ?></td>
                        <td><?= htmlspecialchars($book['stok']) ?></td>
                        <td><?= htmlspecialchars($book['edisi']) ?></td>
                        <td>
                            <a href="crud/form.php?id=<?= $book['id'] ?>" class="btn btn-edit">Edit</a>
                            <a href="index.php?hapus=<?= $book['id'] ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>