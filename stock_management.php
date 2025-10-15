<?php

session_start();


if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}

include 'connection.php';


$product_sql = "SELECT product_name FROM products";
$product_result = $conn->query($product_sql);


$stock_sql = "SELECT * FROM stock";
$stock_result = $conn->query($stock_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Management</title>
    <link rel="stylesheet" href="style3.css">
</head>
<body>
    <header>
        <a href="https://www.autoliv.com/">
            <img src="Autoliv_logo_2.webp" alt="logo" height="50" width="100">
        </a>
        <nav>
            <ul>
                <li><a href="home_page.html">Home Page</a></li>
                <li><a href="about_page.html">About</a></li>
            </ul>
        </nav>
    </header>
    <h1>Stock Management</h1>

    <form method="POST" action="process.php">
        <label for="product_name">Product Name:</label>
        <select name="product_name" id="product_name" required>
            <option value="">Select a product</option>
            <?php if ($product_result->num_rows > 0): ?>
                <?php while ($row = $product_result->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($row['product_name']); ?>">
                        <?php echo htmlspecialchars($row['product_name']); ?>
                    </option>
                <?php endwhile; ?>
            <?php else: ?>
                <option value="">No products available</option>
            <?php endif; ?>
        </select>

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" id="quantity" required>

        <label for="stock_date">Stock Date:</label>
        <input type="date" name="stock_date" id="stock_date" required>

        <button type="submit">Add Stock</button>
    </form>

    <a href="add_product.php">Add New Product</a>

   
    <form id="editForm" method="POST" action="process.php" style="display: none;">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="product_id" id="edit_product_id">

        <label for="edit_product_name">Product Name:</label>
        <input type="text" name="product_name" id="edit_product_name" readonly>

        <label for="edit_quantity">Quantity:</label>
        <input type="number" name="quantity" id="edit_quantity" required>

        <label for="edit_stock_date">Stock Date:</label>
        <input type="date" name="stock_date" id="edit_stock_date" required>

        <button type="submit">Update Stock</button>
    </form>

   
<h2>Existing Stock</h2>
<table>
    <thead>
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Quantity</th> 
            <th>Rest</th> 
            <th>Purchase Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($stock_result->num_rows > 0): ?>
            <?php while ($row = $stock_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['product_id']); ?></td>
                    <td>
                        <a href="manage_laptops.php?product_name=<?php echo urlencode($row['product_name']); ?>">
                            <?php echo htmlspecialchars($row['product_name']); ?>
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($row['rest']); ?></td> 
                    <td><?php echo htmlspecialchars($row['quantity']); ?></td> 
                    <td><?php echo htmlspecialchars($row['stock_date']); ?></td>
                    <td>
                        <a href="process.php?action=delete&id=<?php echo htmlspecialchars($row['product_id']); ?>">Delete</a>
                        <button type="button" onclick="editStock(
                            <?php echo htmlspecialchars($row['product_id']); ?>,
                            '<?php echo addslashes($row['product_name']); ?>',
                            <?php echo htmlspecialchars($row['quantity']); ?>,
                            '<?php echo htmlspecialchars($row['stock_date']); ?>'
                        )">Edit</button>
                    </td>  
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No stock available.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

    <script>
        function editStock(product_id, product_name, quantity, stock_date) {
            document.getElementById('editForm').style.display = 'block';
            document.getElementById('edit_product_id').value = product_id;
            document.getElementById('edit_product_name').value = product_name;
            document.getElementById('edit_quantity').value = quantity;
            document.getElementById('edit_stock_date').value = stock_date;
            document.getElementById('editForm').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
</body>
</html>



