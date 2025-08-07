<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include_once "../config/db.php";

// Ensure only logged-in admin or super admin
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'superadmin'])) {
  header("Location: ../api/login.php");
  exit;
}

$db = (new Database())->getConnection();
// Pagination setup
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total count
$totalStmt = $db->query("SELECT COUNT(*) FROM products");
$totalRows = $totalStmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);

// Now fetch products with LIMIT
$stmt = $db->prepare("SELECT p.*, u.name AS created_by, c.name AS category
                      FROM products p 
                      JOIN users u ON p.created_by = u.id
                      LEFT JOIN categories c ON p.category_id = c.id
                      ORDER BY p.created_at DESC 
                      LIMIT $limit OFFSET $offset");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin - Products</title>
    <link rel="stylesheet" href="../styles.css" />
    <script src="../script.js" defer></script>
    <style>
    .product-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    .product-table th,
    .product-table td {
        border: 1px solid #444;
        padding: 0.75rem;
        text-align: left;
        color: #eee;
    }

    .product-table th {
        background-color: #222;
    }

    .action-btns button {
        margin-right: 0.5rem;
        padding: 0.4rem 0.8rem;
        border: none;
        cursor: pointer;
    }

    .edit-btn {
        background-color: #e48525;
        color: white;
    }

    .delete-btn {
        background-color: crimson;
        color: white;
    }

    .add-btn {
        background-color: #138160;
        color: white;
        padding: 0.6rem 1.2rem;
        border: none;
        margin-bottom: 1rem;
        cursor: pointer;
    }

    .popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.6);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 999;
    }

    .popup-box {
        background: #1e1e1e;
        padding: 2rem;
        border-radius: 8px;
        width: 90%;
        max-width: 500px;
    }

    .popup-box input,
    .popup-box textarea {
        width: 100%;
        margin-bottom: 1rem;
        padding: 0.6rem;
        border: 1px solid #555;
        background: #2b2b2b;
        color: white;
    }

    .popup-box .form-actions {
        display: flex;
        justify-content: space-between;
    }

    .popup-box .cancel-btn {
        background-color: #444;
        color: white;
    }

    select[name="category_id"] {
        width: 100%;
        padding: 0.6rem;
        margin-bottom: 1rem;
        border: 1px solid #555;
        background-color: #2b2b2b;
        color: #fff;
        border-radius: 4px;
        font-size: 1rem;
        outline: none;
        appearance: none;
        /* Removes default arrow in some browsers */
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20width%3D%2210%22%20height%3D%227%22%20viewBox%3D%220%200%2010%207%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cpath%20d%3D%22M0%200l5%207%205-7z%22%20fill%3D%22%23fff%22/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 0.6rem;
    }

    select[name="category_id"]:focus {
        border-color: #e48525;
        box-shadow: 0 0 0 2px rgba(228, 133, 37, 0.3);
    }

    /* Responsiveness */
    @media (max-width: 599px) {

        .product-table,
        .product-table th,
        .product-table td {
            font-size: 0.8rem;
        }

        .add-btn {
            width: 100%;
        }
    }

    @media (min-width: 600px) and (max-width: 900px) {

        .product-table td,
        .product-table th {
            font-size: 0.9rem;
        }
    }

    @media (min-width: 1921px) {

        .product-table th,
        .product-table td {
            font-size: 1.2rem;
        }
    }
    </style>
</head>

<body>
    <?php if (isset($_GET['success'])): ?>
    <div class="success-msg">Product added successfully.</div>
    <?php elseif (isset($_GET['error'])): ?>
    <div class="error-msg">Failed to add product. Please try again.</div>
    <?php elseif (isset($_GET['deleted'])): ?>
    <div class="success-msg">Product deleted successfully.</div>
    <?php endif; ?>

    <header class="top-nav">
        <div class="nav-left">
            <h2 style="color: #fff;">Super Admin Panel</h2>
        </div>
        <div class="nav-right">
            <span class="admin-name">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <a href="logout.php" class="logout-link">Logout</a>
        </div>
    </header>

    <section class="profile-section">
        <div class="profile-sidebar">
            <ul>
                <li><a href="dashboard.php">My Profile</a></li>
                <li class="active"><a href="admin-products.php">Products</a></li>
                <li><a href="admin-orders.php">View Orders</a></li>
                <li><a href="admin-stock.php">View Stock</a></li>
                <li><a href="admin-add-admin.php">Add Admin</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="profile-form-box">
            <button class="add-btn" onclick="document.getElementById('popup').style.display='flex'">+ Add New
                Product</button>

            <table class="product-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Created By</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><img src="../uploads/<?= htmlspecialchars($product['image']) ?>" width="50"></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= htmlspecialchars($product['category'] ?? 'Uncategorized') ?></td>
                        <td><?= htmlspecialchars($product['description']) ?></td>
                        <td><?= number_format($product['price'], 2) ?> RWF</td>
                        <td><?= (int) $product['stock'] ?></td>
                        <td><?= $product['created_at'] ?></td>
                        <td><?= $product['updated_at'] ?></td>
                        <td><?= htmlspecialchars($product['created_by']) ?></td>
                        <td class="action-btns">
                            <button class="edit-btn"
                                onclick='openEditPopup(<?= json_encode($product, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'>
                                Edit
                            </button>
                            <a href="delete-product.php?id=<?= $product['id'] ?>"
                                onclick="return confirm('Are you sure you want to delete this product?')">
                                <button class="delete-btn">Delete</button>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="pagination">
                <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>">&laquo; Prev</a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>">Next &raquo;</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Add Product Popup -->
    <div class="popup-overlay" id="popup">
        <div class="popup-box">
            <form method="post" action="insert-product.php" enctype="multipart/form-data">
                <h3 style="color:#fff;">Add Product</h3>
                <input type="text" name="name" placeholder="Product Name" required />
                <!-- Category Dropdown -->
                <select name="category_id" required>
                    <option value="">Select Category</option>
                    <?php
                    $catStmt = $db->query("SELECT id, name FROM categories ORDER BY name ASC");
                    while ($cat = $catStmt->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php } ?>
                </select>
                <textarea name="description" placeholder="Description" rows="3" required></textarea>
                <input type="number" step="0.01" name="price" placeholder="Price" required />
                <input type="number" name="stock" placeholder="Stock quantity" required />
                <input type="file" name="image" accept="image/*" required />
                <div class="form-actions">
                    <button type="button" class="cancel-btn"
                        onclick="document.getElementById('popup').style.display='none'">Cancel</button>
                    <button type="submit" class="order-btn">Add</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Product Popup moved OUTSIDE -->
    <div class="popup-overlay" id="editPopup">
        <div class="popup-box">
            <form method="post" action="update-product.php" enctype="multipart/form-data">
                <h3 style="color:#fff;">Edit Product</h3>
                <input type="hidden" name="product_id" id="edit-id" />
                <input type="text" name="name" id="edit-name" placeholder="Product Name" required />
                <select name="category_id" id="edit-category" required>
                    <option value="">Select Category</option>
                    <?php
                    $catStmt = $db->query("SELECT id, name FROM categories ORDER BY name ASC");
                    while ($cat = $catStmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<option value=\"{$cat['id']}\">" . htmlspecialchars($cat['name']) . "</option>";
                    }
                ?>
                </select>
                <textarea name="description" id="edit-description" placeholder="Description" rows="3"
                    required></textarea>
                <input type="number" step="0.01" name="price" id="edit-price" placeholder="Price" required />
                <input type="number" name="stock" id="edit-stock" placeholder="Stock quantity" required />
                <input type="file" name="image" id="edit-image" accept="image/*" />
                <div class="form-actions">
                    <button type="button" class="cancel-btn"
                        onclick="document.getElementById('editPopup').style.display='none'">Cancel</button>
                    <button type="submit" class="order-btn">Update</button>
                </div>
            </form>
        </div>
    </div>
    <script>
    function openEditPopup(product) {
        document.getElementById('edit-id').value = product.id;
        document.getElementById('edit-name').value = product.name;
        document.getElementById('edit-category').value = product.category_id ?? '';
        document.getElementById('edit-description').value = product.description;
        document.getElementById('edit-price').value = product.price;
        document.getElementById('edit-stock').value = product.stock;

        // Show the edit popup
        document.getElementById('editPopup').style.display = 'flex';
    }
    </script>
</body>

</html>