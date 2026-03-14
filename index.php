<?php
require 'db.php';

$limit = 2;

$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchQuery = '';
$params = [];

if ($search !== '') {
    $searchQuery = "WHERE name LIKE :search";
    $params[':search'] = '%' . $search . '%';
}

$countSql = "SELECT COUNT(*) FROM products $searchQuery";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalProducts = $countStmt->fetchColumn();

$totalPages = ceil($totalProducts / $limit);

$sql = "SELECT * FROM products $searchQuery ORDER BY id DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);

if ($search !== '') {
    $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$products = $stmt->fetchAll();
if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    if (count($products) > 0) {
        foreach ($products as $product) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($product['name']) . '</td>';
            echo '<td>' . htmlspecialchars($product['description']) . '</td>';
            echo '<td>$' . htmlspecialchars($product['price']) . '</td>';
            echo '<td>';
            if ($product['image']) {
                echo '<img src="uploads/' . htmlspecialchars($product['image']) . '" width="50" alt="Image">';
            } else {
                echo 'No image';
            }
            echo '</td>';
            echo '<td>' . htmlspecialchars($product['availability_date']) . '</td>';
            echo '<td>' . ($product['in_stock'] ? 'In Stock' : 'Out of Stock') . '</td>';
            echo '<td>
                    <a href="edit.php?id=' . $product['id'] . '" class="btn-edit">Edit</a>
                    <a href="#" class="btn-delete ajax-delete" data-id="' . $product['id'] . '">Delete</a>
                  </td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="7" style="text-align: center;">No products found.</td></tr>';
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?= $_SESSION['error'] ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    <h1>Product List</h1>

    <form action="index.php" method="GET" style="margin-bottom: 20px;">
        <input type="text" name="search" id="searchInput" placeholder="Search by name..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
        <?php if ($search !== ''): ?>
            <a href="index.php" class="btn-secondary">Clear Filter</a>
        <?php endif; ?>
    </form>

    <a href="create.php" class="btn" style="display: inline-block; margin-bottom: 20px;">Add New Product</a>

    <table border="1" style="width: 100%; border-collapse: collapse;">
        <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Image</th>
            <th>Availability Date</th>
            <th>Stock Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody id="tableBody">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td><?= htmlspecialchars($product['description']) ?></td>
                    <td>$<?= htmlspecialchars($product['price']) ?></td>
                    <td>
                        <?php if ($product['image']): ?>
                            <img src="uploads/<?= htmlspecialchars($product['image']) ?>" width="50" alt="Image">
                        <?php else: ?>
                            No image
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($product['availability_date']) ?></td>
                    <td><?= $product['in_stock'] ? 'In Stock' : 'Out of Stock' ?></td>
                    <td>
                        <a href="edit.php?id=<?= $product['id'] ?>" class="btn-edit">Edit</a> |
                        <a href="#" class="btn-delete ajax-delete" data-id="<?= $product['id'] ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" style="text-align: center;">No products found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <?php if ($totalPages > 1): ?>
        <div class="pagination" style="margin-top: 20px;">

            <?php if ($page > 1): ?>
                <a href="?search=<?= urlencode($search) ?>&page=<?= $page - 1 ?>">Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $page): ?>
                    <strong><?= $i ?></strong> <?php else: ?>
                    <a href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?search=<?= urlencode($search) ?>&page=<?= $page + 1 ?>">Next</a>
            <?php endif; ?>

        </div>
    <?php endif; ?>

</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const tableBody = document.getElementById('tableBody');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchValue = this.value;
                fetch(`index.php?search=${encodeURIComponent(searchValue)}&ajax=1`)
                    .then(response => response.text())
                    .then(html => {
                        tableBody.innerHTML = html;
                        attachDeleteEvents();
                    })
                    .catch(error => console.error('Error:', error));
            });
        }

        document.addEventListener('click', function(e) {
            if (e.target.closest('.pagination') && e.target.tagName === 'A') {
                e.preventDefault();
                const url = e.target.href;

                fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');

                        const newTableBody = doc.getElementById('tableBody').innerHTML;
                        const newPagination = doc.querySelector('.pagination') ? doc.querySelector('.pagination').innerHTML : '';

                        tableBody.innerHTML = newTableBody;
                        const paginationContainer = document.querySelector('.pagination');
                        if (paginationContainer) {
                            paginationContainer.innerHTML = newPagination;
                        }

                        window.history.pushState({path: url}, '', url);

                        attachDeleteEvents();
                    })
                    .catch(error => console.error('Error fetching page:', error));
            }
        });

        function attachDeleteEvents() {
            const deleteBtns = document.querySelectorAll('.ajax-delete');
            deleteBtns.forEach(button => {
                button.replaceWith(button.cloneNode(true));
            });

            document.querySelectorAll('.ajax-delete').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (!confirm('Are you sure you want to delete this product via AJAX?')) return;

                    const productId = this.getAttribute('data-id');
                    const row = this.closest('tr');

                    fetch(`delete.php?id=${productId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                row.style.transition = "opacity 0.4s ease, transform 0.4s ease";
                                row.style.opacity = "0";
                                row.style.transform = "translateX(-20px)";
                                setTimeout(() => row.remove(), 400);
                            } else {
                                alert("Error: " + data.message);
                            }
                        });
                });
            });
        }

        attachDeleteEvents();
    });
</script>
</body>
</html>