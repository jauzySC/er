<?php
require 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $isbn = trim($_POST['isbn']);
    $quantity = (int)$_POST['quantity'];
    $synopsis = trim($_POST['synopsis']);

    // Handle file upload
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir);
    $fileName = basename($_FILES['image']['name']);
    $targetPath = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
        $stmt = $conn->prepare("
            INSERT INTO books (title, author, isbn, quantity, synopsis, image)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sssiss", $title, $author, $isbn, $quantity, $synopsis, $targetPath);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Book <strong>" . htmlspecialchars($title) . "</strong> added successfully!";
            header("Location: home.php");
            exit;
        } else {
            $_SESSION['error'] = "Database error: " . $conn->error;
        }
    } else {
        $_SESSION['error'] = "Error uploading image. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add New Book</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      padding: 40px;
    }
    .container {
      max-width: 600px;
      background: white;
      margin: auto;
      padding: 25px 35px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h1 { text-align: center; margin-bottom: 20px; }
    label { font-weight: bold; display: block; margin-top: 15px; }
    input, textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
    }
    textarea {
      resize: vertical;
      height: 120px;
    }
    button, a.btn {
      display: inline-block;
      padding: 10px 18px;
      border-radius: 8px;
      text-decoration: none;
      border: none;
      cursor: pointer;
      margin-top: 20px;
    }
    button {
      background: #007bff;
      color: white;
    }
    button:hover {
      background: #0069d9;
    }
    a.btn {
      background: #dc3545;
      color: white;
      margin-left: 10px;
    }
    a.btn:hover {
      background: #b52a38;
    }
    .message {
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 15px;
      font-weight: bold;
    }
    .success { background: #d1e7dd; color: #0f5132; }
    .error { background: #f8d7da; color: #842029; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Add New Book</h1>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="message error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php elseif (isset($_SESSION['success'])): ?>
      <div class="message success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <label>Title</label>
      <input type="text" name="title" required>

      <label>Author</label>
      <input type="text" name="author">

      <label>ISBN</label>
      <input type="text" name="isbn">

      <label>Quantity</label>
      <input type="number" name="quantity" value="1" min="1">

      <label>Synopsis</label>
      <textarea name="synopsis" placeholder="Enter book synopsis..."></textarea>

      <label>Book Image</label>
      <input type="file" name="image" accept="image/*">

      <button type="submit">Add Book</button>
      <a href="home.php" class="btn">Cancel</a>
    </form>
  </div>
</body>
</html>
