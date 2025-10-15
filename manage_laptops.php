<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}
include 'connection.php';

$product_name = $_GET['product_name'] ?? '';

$laptops_sql = "SELECT * FROM product_assignments WHERE product_name = ?";
$stmt = $conn->prepare($laptops_sql);


if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("s", $product_name);
$stmt->execute();
$laptops_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage <?php echo htmlspecialchars($product_name); ?></title>
    <link rel="stylesheet" href="style5.css">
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
    <a href="stock_management.php">Back to Stock Management</a>
    <h1>Manage <?php echo htmlspecialchars($product_name); ?></h1>

    <form method="POST" action="process_assignments.php">
        <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product_name); ?>">
        <label for="employee_name">Employee Name:</label>
        <input type="text" name="employee_name" id="employee_name" required>

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" id="quantity" required>

        <label for="operation_date">Operation Date:</label>
        <input type="date" name="operation_date" id="operation_date" required>

        <button type="submit">Assign Product</button>
    </form>

    <h2>Assignments</h2>
    <table>
        <thead>
            <tr>
                <th>Employee Name</th>
                <th>Quantity</th>
                <th>Operation Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($laptops_result->num_rows > 0): ?>
                <?php while ($row = $laptops_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['employee_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                        <td><?php echo htmlspecialchars($row['operation_date']); ?></td>
                        <td>
    <a href="process_assignments.php?action=delete&id_p=<?php echo htmlspecialchars($row['id_p']); ?>&product_name=<?php echo urlencode($product_name); ?>">Delete</a>
    <button type="button" onclick="editAssignment(
        <?php echo htmlspecialchars($row['id_p']); ?>,
        '<?php echo addslashes($row['employee_name']); ?>',
        <?php echo htmlspecialchars($row['quantity']); ?>,
        '<?php echo htmlspecialchars($row['operation_date']); ?>'
    )">Edit</button>
</td>


                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No assignments available.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <form id="editForm" method="POST" action="process_assignments.php" style="display: none;">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id_p" id="edit_id">
        <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product_name); ?>">

        <label for="edit_employee_name">Employee Name:</label>
        <input type="text" name="employee_name" id="edit_employee_name" required>

        <label for="edit_quantity">Quantity:</label>
        <input type="number" name="quantity" id="edit_quantity" required>

        <label for="edit_operation_date">Operation Date:</label>
        <input type="date" name="operation_date" id="edit_operation_date" required>

        <button type="submit">Update Assignment</button>
    </form>

    <script>
        function editAssignment(id_p, employee_name, quantity, operation_date) {
    document.getElementById('editForm').style.display = 'block';
    document.getElementById('edit_id').value = id_p;
    document.getElementById('edit_employee_name').value = employee_name;
    document.getElementById('edit_quantity').value = quantity;
    document.getElementById('edit_operation_date').value = operation_date;
    document.getElementById('editForm').scrollIntoView({ behavior: 'smooth' });
}

    </script>
</body>
</html>
