<?php
require_once __DIR__ . "/buku.php";

$buku = new Buku();
$id = isset($_GET['id']) ? $_GET['id'] : null;
$isEdit = !empty($id);
$data = null;

if($isEdit){
    $res = $buku->getBukuById($id);
    $data = $res[0] ?? null;
}

if(isset($_POST['submit'])){
    $payload=[
        'judul' => $_POST['judul'],
        'penulis' => $_POST['penulis'],
        'kategori' => $_POST['kategori'],
        'stok' => (int) $_POST['stok']
    ];
    if($buku->addBuku($payload)) {
        echo "<script>alert('Data buku berhasil disimpan'); window.location.href='index.php';</script>";
        exit;
    }
}

if (isset($_POST['update'])){
    $payload=[
        'judul' => $_POST['judul'],
        'penulis' => $_POST['penulis'],
        'kategori' => $_POST['kategori'],
        'stok' =>(int) $_POST['stok']
    ];

    if ($buku->updateBuku($id, $payload)){
        echo "<script>alert('Data buku berhasil diperbarui'); window.location.href='index.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?></title>
  <style>
    body { 
      font-family: Arial, sans-serif; 
      background: lightpink; 
      color: #222; 
      margin: 0; 
      padding: 30px; 
    }
    .box { 
      max-width: 540px; 
      margin: 0 auto; 
      background: lightgreen; 
      padding: 24px; 
      border-radius: 6px; 
      border: 1px solid #e0e0e0; 
    }
    h1 { 
      margin: 0 0 18px 0; 
      font-size: 22px; 
    }
    .group { 
      margin-bottom: 14px; 
    }
    label { 
      display: block; 
      font-size: 14px; 
      font-weight: bold; 
      margin-bottom: 6px; 
    }
    input[type="text"], input[type="number"] {
      width: 100%; 
      box-sizing: border-box; 
      padding: 9px 10px; 
      border: 1px solid #ccc; 
      border-radius: 4px; 
      font-size: 14px; 
    }
    .actions { 
      margin-top: 20px; 
      display: flex; 
      gap: 10px; 
    }
    button { 
      background: #222; 
      color: #fff; 
      border: none; 
      padding: 9px 16px; 
      border-radius: 4px; 
      cursor: pointer; 
      font-size: 14px; 
      
    }
    .batal { 
      background: #eee; 
      color: #222; 
      text-decoration: none; 
      padding: 9px 14px; 
      border-radius: 4px; 
      font-size: 14px; 
    }
  </style>
</head>
<body>
  <div class="box">
    <h1><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?></h1>

    <form method="post">
      <div class="group">
        <label for="judul">Judul Buku</label>
        <input type="text" id="judul" name="judul" value="<?= $data['judul'] ?? '' ?>" required>
      </div>

      <div class="group">
        <label for="penulis">Penulis</label>
        <input type="text" id="penulis" name="penulis" value="<?= $data['penulis'] ?? '' ?>" required>
      </div>

      <div class="group">
        <label for="kategori">Kategori</label>
        <input type="text" id="kategori" name="kategori" value="<?= $data['kategori'] ?? '' ?>" required>
      </div>

      <div class="group">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="<?= $data['stok'] ?? '1' ?>" required>
      </div>

      <div class="actions">
        <button type="submit" name="<?= $isEdit ? 'update' : 'submit' ?>">
          <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Buku' ?>
        </button>
        <a href="index.php" class="batal">Kembali</a>
      </div>
    </form>
  </div>
</body>
</html>