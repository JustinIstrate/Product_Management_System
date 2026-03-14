<?php
require 'db.php';

$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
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

    $imageName = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileSize = $_FILES['image']['size'];
        $fileType = $_FILES['image']['type'];

        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedExtn = ["jpg", "jpeg", "png", "gif", "webp"];
        if (in_array($fileExtension, $allowedExtn)) {
            $imageName = time() . '_' . $fileName;
            $uploadFileDir = 'uploads/';
            $dest_path = $uploadFileDir . $imageName;

            if (!move_uploaded_file($fileTmpPath, $dest_path)) {
                $errors[] = "Error moving the uploaded file.";
            }
        } else {
            $errors[] = "Invalid image type. Only JPG, PNG, GIF, and WEBP are allowed.";
        }
    }

    if (empty($errors)) {
        try {
            $sql = "INSERT INTO products (name, description, price, image, availability_date, in_stock) 
                    VALUES (:name, :description, :price, :image, :availability_date, :in_stock)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':price' => $price,
                ':image' => $imageName,
                ':availability_date' => empty($availability_date) ? null : $availability_date,
                ':in_stock' => $in_stock
            ]);
            $_SESSION['success'] = "Product created successfully!";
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
    <title>Add New Product</title>
    <link rel="stylesheet" href="style.css">
    <style>
        form { max-width: 500px; margin: 20px auto; display: flex; flex-direction: column; gap: 15px; }
        label { font-weight: bold; }
        .error { color: red; }
    </style>
</head>
<body>

<div class="container">
    <h1>Create Product</h1>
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

    <form action="create.php" method="POST" enctype="multipart/form-data">

        <div>
            <label for="name">Name *</label><br>
            <input type="text" id="name" name="name" required>
        </div>

        <div>
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="4"></textarea>
        </div>

        <div>
            <label for="price">Price *</label><br>
            <input type="number" id="price" name="price" step="0.01" required>
        </div>

        <div>
            <label for="image">Image</label><br>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <div>
            <label for="availability_date">Availability Date</label><br>
            <input type="date" id="availability_date" name="availability_date">
        </div>

        <div>
            <label>
                <input type="checkbox" name="in_stock" checked> In Stock
            </label>
        </div>

        <button type="submit">Save Product</button>
    </form>
</div>

</body>
</html>
