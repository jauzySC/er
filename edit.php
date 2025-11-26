<?php
require 'config.php';
session_start();

if (!isset($_GET['id'])) {
    $_SESSION['error'] = "No book ID provided.";
    header("Location: home.php");
    exit;
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if (!$book) {
    $_SESSION['error'] = "Book not found.";
    header("Location: home.php");
    exit;
}
//form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $isbn = trim($_POST['isbn']);
    $quantity = (int)$_POST['quantity'];
    $synopsis = trim($_POST['synopsis']);
    $imagePath = $book['image'];

    // Handle file upload
   if (!empty($_FILES['image']['name'])) {
        $uploadDir = 'uploads/';
        $fileName = basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = $targetPath;

            // Optional: delete old image file if desired
            if (file_exists($book['image']) && $book['image'] !== $targetPath) {
                unlink($book['image']);
            }
        } else {
            $_SESSION['error'] = "Error uploading new image.";
            header("Location: edit.php?id=$id");
            exit;
        }
    }
    $stmt = $conn->prepare("
        UPDATE books
        SET title = ?, author = ?, isbn = ?, quantity = ?, synopsis = ?, image = ?
        WHERE id = ?
    ");
    $stmt->bind_param("sssissi", $title, $author, $isbn, $quantity, $synopsis, $imagePath, $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Book updated successfully!";
        header("Location: home.php");
        exit;
    } else {
        $_SESSION['error'] = "Error updating book.";
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Book</title>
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
    a.btn {
      background: #dc3545;
      color: white;
    }
    .alert {
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 15px;
    }
    .alert-success {
      background: #d1e7dd;
      color: #0f5132;
    }
    .alert-error {
      background: #f8d7da;
      color: #842029;
    }
    img.preview {
      width: 100px;
      height: auto;
      border-radius: 8px;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Edit Book</h1>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']) ?></div>
      <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <label>Title</label>
      <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>

      <label>Author</label>
      <input type="text" name="author" value="<?= htmlspecialchars($book['author']) ?>">

      <label>ISBN</label>
      <input type="text" name="isbn" value="<?= htmlspecialchars($book['isbn']) ?>">

      <label>Quantity</label>
      <input type="number" name="quantity" value="<?= htmlspecialchars($book['quantity']) ?>" min="1">

      <label>Synopsis</label>
      <textarea name="synopsis"><?= htmlspecialchars($book['synopsis']) ?></textarea>

      <label>Book Image</label>
      <?php if ($book['image']): ?>
        <img src="<?= htmlspecialchars($book['image']) ?>" class="preview" alt="Book Image">
      <?php endif; ?>
      <input type="file" name="image" accept="image/*">

      <button type="submit">Save Changes</button>
      <a href="home.php" class="btn">Cancel</a>
    </form>
  </div>
</body>
</html>
