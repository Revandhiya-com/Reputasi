<?php
// admin/delete_product.php
require_once '../config/database.php';
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id > 0) {
    // If there were actual files uploaded, we would unlink() them here before deleting the db record
    $stmt = $conn->prepare("DELETE FROM produk WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

header("Location: index.php");
exit;
?>
