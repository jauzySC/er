<?php
require 'config.php';
session_start();
$result = $conn->query("SELECT * FROM books ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jausy’s Library</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      padding: 40px;
    }
    h1 {
      text-align: center;
      margin-bottom: 30px;
    }
    .add-btn {
      display: block;
      width: fit-content;
      background: #28a745;
      color: white;
      text-decoration: none;
      padding: 10px 15px;
      border-radius: 8px;
      margin: 0 auto 30px auto;
      transition: background 0.3s ease;
    }
    .add-btn:hover {
      background: #218838;
    }
    .card {
      position: relative;
      background: white;
      padding: 20px;
      margin-bottom: 25px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }
    .card:hover {
      transform: translateY(-2px);
    }
    .action-buttons {
      position: absolute;
      top: 10px;
      right: 10px;
      display: flex;
      gap: 10px;
    }
    .action-btn {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 1.2rem;
      transition: transform 0.2s, background 0.3s;
    }
    .action-btn.edit {
      background: #007bff;
      color: white;
    }
    .action-btn.edit:hover {
      background: #0056b3;
      transform: scale(1.1);
    }
    .action-btn.delete {
      background: #dc3545;
      color: white;
    }
    .action-btn.delete:hover {
      background: #a71d2a;
      transform: scale(1.1);
    }
    img {
      max-width: 200px;
      height: auto;
      border-radius: 8px;
      margin-top: 10px;
      display: block;
    }
    .synopsis {
      margin-top: 15px;
      color: #333;
      line-height: 1.5;
      white-space: pre-line;
    }
    .text-muted {
      color: #777;
      font-size: 14px;
      margin-top: 10px;
    }
  </style>
</head>

<body>
  <h1>My Library Inventory</h1>
  <a href="add.php" class="add-btn">Tambah buku</a>

  <?php while ($row = $result->fetch_assoc()): ?>
    <div class="card">
      <div class="action-buttons">
        <a href="edit.php?id=<?= $row['id'] ?>" style="text-decoration: none;" class="action-btn edit" title="Edit Book">✎</a>
        <a href="delete.php?id=<?= $row['id'] ?>" style="text-decoration: none;" class="action-btn delete" title="Delete Book" onclick="return confirm('Apakah kamu yakin untuk menghapus buku ini?');">✕</a>
      </div>

      <h6 class="text-muted">ISBN: <?= htmlspecialchars($row['isbn']) ?></h6>
      <h3><?= htmlspecialchars($row['title']) ?></h3>
      <p><strong>Author:</strong> <?= htmlspecialchars($row['author']) ?></p>

      <?php if (!empty($row['image'])): ?>
        <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
      <?php endif; ?>

      <?php if (!empty($row['synopsis'])): ?>
        <p class="synopsis"><?= nl2br(htmlspecialchars($row['synopsis'])) ?></p>
      <?php endif; ?>

      <p class="text-muted"><?= htmlspecialchars($row['created_at']) ?></p>
    </div>
  <?php endwhile; ?>
</body>
</html>
