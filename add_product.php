<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = $_POST['product_name'];

    // Add the product to the products table
    $sql = "INSERT INTO products (product_name) VALUES ('$product_name')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('New product added successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="style4.css">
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
    <h1>Add New Product</h1>
    <form method="POST" action="add_product.php">
        <label for="product_name">Product Name:</label>
        <input type="text" name="product_name" id="product_name" required>
        <button type="submit">Add Product</button>
    </form>
    <a href="stock_management.php">Back to Stock Management</a>
</body>
</html>
