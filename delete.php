<?php
require 'config.php';
session_start();

if (isset($_GET['id'])) {
    $book_id = intval($_GET['id']);

    // Fetch image path before deleting
    $stmt = $conn->prepare("SELECT image FROM books WHERE id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();

    if ($book) {
        // Delete image file if it exists
        if (!empty($book['image']) && file_exists($book['image'])) {
            unlink($book['image']);
        }

        // Delete book record
        $delete_stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
        $delete_stmt->bind_param("i", $book_id);
        $delete_stmt->execute();

        // Optional success feedback (using session)
        $_SESSION['message'] = "Buku telah berhasil dihapus.";
    } else {
        $_SESSION['message'] = "Buku tidak dapat ditemukan.";
    }

    // Redirect to home
    header("Location: home.php");
    exit;
} else {
    // If no ID provided, redirect safely
    header("Location: home.php");
    exit;
}
?>
