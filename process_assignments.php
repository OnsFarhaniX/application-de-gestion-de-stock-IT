<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = $_POST['product_name'];
    $employee_name = $_POST['employee_name'];
    $quantity = $_POST['quantity'];
    $operation_date = $_POST['operation_date'];

   
    if ($_POST['action'] == 'edit' && isset($_POST['id_p'])) {
        $id_p = $_POST['id_p'];

        
        $stmt = $conn->prepare("SELECT quantity FROM product_assignments WHERE id_p = ?");
        $stmt->bind_param("i", $id_p);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $previous_quantity = $row['quantity'];

        
        $stmt = $conn->prepare("UPDATE product_assignments SET employee_name = ?, quantity = ?, operation_date = ? WHERE id_p = ?");
        $stmt->bind_param("sisi", $employee_name, $quantity, $operation_date, $id_p);
        $stmt->execute();

     
        $difference = $quantity - $previous_quantity;
        $stmt = $conn->prepare("UPDATE stock SET quantity = quantity - ? WHERE product_name = ?");
        $stmt->bind_param("is", $difference, $product_name);
        $stmt->execute();
    } else {
       
        $stmt = $conn->prepare("INSERT INTO product_assignments (product_name, employee_name, quantity, operation_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $product_name, $employee_name, $quantity, $operation_date);
        $stmt->execute();

       
        $stmt = $conn->prepare("UPDATE stock SET quantity = quantity - ? WHERE product_name = ?");
        $stmt->bind_param("is", $quantity, $product_name);
        $stmt->execute();
    }
    header("Location: manage_laptops.php?product_name=" . urlencode($product_name));
    exit();
} elseif ($_GET['action'] == 'delete' && isset($_GET['id_p']) && isset($_GET['product_name'])) {
    $id_p = $_GET['id_p'];
    $product_name = $_GET['product_name'];

    
    $stmt = $conn->prepare("SELECT quantity FROM product_assignments WHERE id_p = ?");
    $stmt->bind_param("i", $id_p);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $quantity = $row['quantity'];

    
    $stmt = $conn->prepare("DELETE FROM product_assignments WHERE id_p = ?");
    $stmt->bind_param("i", $id_p);
    $stmt->execute();

    
    $stmt = $conn->prepare("UPDATE stock SET quantity = quantity + ? WHERE product_name = ?");
    $stmt->bind_param("is", $quantity, $product_name);
    $stmt->execute();

    header("Location: manage_laptops.php?product_name=" . urlencode($product_name));
    exit();
}

$conn->close();
?>
