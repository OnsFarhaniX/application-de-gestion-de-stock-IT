<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = $_POST['product_name'];
    $quantity = $_POST['quantity'];
    $stock_date = $_POST['stock_date'];

    
    $sql = "SELECT * FROM stock WHERE product_name = '$product_name'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        
        $row = $result->fetch_assoc();
        $new_quantity = $quantity; 
        $new_rest = $row['rest'] + ($quantity - $row['quantity']); 

        $update_sql = "UPDATE stock SET quantity = $new_quantity, rest = $new_rest, stock_date = '$stock_date' WHERE product_name = '$product_name'";
        if ($conn->query($update_sql) === TRUE) {
            header("Location: stock_management.php"); 
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        
        $insert_sql = "INSERT INTO stock (product_name, quantity, rest, stock_date) VALUES ('$product_name', $quantity, $quantity, '$stock_date')";
        if ($conn->query($insert_sql) === TRUE) {
            header("Location: stock_management.php"); 
        } else {
            echo "Error: " . $conn->error;
        }
    }
} elseif ($_GET['action'] == 'delete' && isset($_GET['id'])) {
    
    $product_id = $_GET['id'];
    $delete_sql = "DELETE FROM stock WHERE product_id = $product_id";

    if ($conn->query($delete_sql) === TRUE) {
        header("Location: stock_management.php"); // Redirect after deletion
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
