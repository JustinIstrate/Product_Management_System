<?php
require 'db.php';

header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $product = $stmt->fetch();

        if ($product && !empty($product['image']) && file_exists('uploads/' . $product['image'])) {
            unlink('uploads/' . $product['image']);
        }

        $deleteStmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
        $deleteStmt->execute([':id' => $id]);

        echo json_encode(['success' => true, 'message' => 'Product deleted successfully!']);
        exit;

    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => "Database error: " . $e->getMessage()]);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'No ID provided.']);
exit;