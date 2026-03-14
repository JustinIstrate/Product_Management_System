<?php
require 'db.php';

$errors = [];
$product = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch();

    if (!$product) {
        die("Product not found!");
    }
} else {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $availability_date = $_POST['availability_date'];
    $in_stock = isset($_POST['in_stock']) ? 1 : 0;

    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    if (empty($price) || !is_numeric($price) || $price < 0) {
        $errors[] = "Valid numerical price is required.";
    }

    $imageName = $product['image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];

        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        $allowedExtn = ["jpg", "jpeg", "png", "gif", "webp"];

        if (in_array($fileExtension, $allowedExtn)) {
            $newImageName = time() . '_' . $fileName;
            $dest_path = 'uploads/' . $newImageName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {

                if (!empty($product['image']) && file_exists('uploads/' . $product['image'])) {
                    unlink('uploads/' . $product['image']);
                }
                $imageName = $newImageName;
            } else {
                $errors[] = "Error moving the uploaded file.";
            }
        } else {
            $errors[] = "Invalid image type.";
        }
    }

    if (empty($errors)) {
        try {
            $sql = "UPDATE products SET 
                    name = :name, 
                    description = :description, 
                    price = :price, 
                    image = :image, 
                    availability_date = :availability_date, 
                    in_stock = :in_stock 
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':price' => $price,
                ':image' => $imageName,
                ':availability_date' => empty($availability_date) ? null : $availability_date,
                ':in_stock' => $in_stock,
                ':id' => $id
            ]);
            $_SESSION['success'] = "Product updated successfully!";
            header("Location: index.php");
            exit;
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
    <style>
        form { max-width: 500px; margin: 20px auto; display: flex; flex-direction: column; gap: 15px; }
        label { font-weight: bold; }
        .error { color: red; }
    </style>
</head>
<body>

<div class="container">
    <h1>Edit Product</h1>
    <a href="index.php" class="btn-secondary" style="margin-bottom: 20px;">Back to Product List</a>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="edit.php?id=<?= $product['id'] ?>" method="POST" enctype="multipart/form-data">

        <div>
            <label for="name">Name *</label><br>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
        </div>

        <div>
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>
        </div>

        <div>
            <label for="price">Price *</label><br>
            <input type="number" id="price" name="price" step="0.01" value="<?= htmlspecialchars($product['price']) ?>" required>
        </div>

        <div>
            <label for="image">Current Image</label><br>
            <?php if ($product['image']): ?>
                <img src="uploads/<?= htmlspecialchars($product['image']) ?>" width="100" alt="Current Image"><br>
            <?php else: ?>
                <p>No image uploaded.</p>
            <?php endif; ?>
            <label for="image">Upload New Image (leaves current if empty)</label><br>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <div>
            <label for="availability_date">Availability Date</label><br>
            <input type="date" id="availability_date" name="availability_date" value="<?= htmlspecialchars($product['availability_date']) ?>">
        </div>

        <div>
            <label>
                <input type="checkbox" name="in_stock" <?= $product['in_stock'] ? 'checked' : '' ?>> In Stock
            </label>
        </div>

        <button type="submit">Save Changes</button>
    </form>
</div>

</body>
</html>