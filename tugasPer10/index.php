<?php
require_once __DIR__ . "/buku.php";

$buku = new Buku();
$daftar = $buku->getAllBuku();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Buku</title>
  <style>
    body{ 
    font-family: Arial, sans-serif; 
    background: #f4f4f4; 
    color: #222; 
    background-color: lightpink;
    margin: 0; 
    padding: 30px; 
  }
    .wrap{ 
      max-width: 960px; 
      margin: 0 auto; 
      background: Plum; 
      padding: 24px; 
      border-radius: 6px; 
      border: 1px solid #e0e0e0; 
    }
    .top{ 
      display: flex; 
      justify-content: space-between; 
      align-items: center; 
      margin-bottom: 18px;
      color:MediumOrchid; 
    }
    h1{ 
      margin: 0; 
      font-size: 22px; 
    }
    .btn-tambah{ 
      background: lightpink; 
      color: #fff; 
      padding: 9px 14px; 
      text-decoration: none; 
      border-radius: 4px; 
      font-size: 14px; 
    }
    table{ 
      width: 100%; 
      border-collapse: collapse; 
    }
    th,td{ 
      padding: 10px 12px; 
      border-bottom: 1px solid #ececec; 
      text-align: left; 
      font-size: 14px; 
    }
    th{ 
      background: MediumOrchid; 
    }
    .aksi-col{ 
      white-space: nowrap; 
    }
    .btn-edit{ 
      background: #efefef; 
      color: #222; 
      border: none; 
      padding: 6px 10px; 
      border-radius: 4px; 
      cursor: pointer; 
      font-size: 13px; 
    }
    .btn-hapus{ 
      background: #fde8e8; 
      color: #b91c1c; 
      border: none; 
      padding: 6px 10px; 
      border-radius: 4px; 
      cursor: pointer; 
      font-size: 13px; 
    }
    form{ 
      display: inline; 
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="top">
      <h1>Daftar Buku Perpustakaan Queeny</h1>
      <a href="log/loginForm.php" class="btn-tambah">LogOut</a>
      <a href="form_buku.php" class="btn-tambah">Add Buku</a>
    </div>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Penulis</th>
          <th>Kategori</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 1;

        foreach ($daftar as $row) {
        ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= $row['judul'] ?></td>
            <td><?= $row['penulis'] ?></td>
            <td><?= $row['kategori'] ?></td>
            <td><?= $row['stok'] ?></td>
            <td class="aksi-col">
              <a href="form_buku.php?id=<?= $row['id'] ?>">
                <button type="button" class="btn-edit">Edit</button>
              </a>
              <form action="hapus_buku.php" method="post" onsubmit="return confirm('Hapus buku ini?')">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <button type="submit" class="btn-hapus">Hapus</button>
              </form>
            </td>
          </tr>
        <?php
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>