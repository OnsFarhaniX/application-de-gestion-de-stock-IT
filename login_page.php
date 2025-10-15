<?php 
$host = 'localhost'; 
$dbname = 'autoliv_db'; 
$username = 'root'; 
$password = ''; 


try {
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    die("Connection failed : " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);


    $stmt = $pdo->prepare("SELECT * FROM user WHERE email = :email LIMIT 1");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
       
        $storedPassword = $user['password']; 

        
        $adminPassword = '1234'; 

        if ($password === $adminPassword) {
        
            session_start();
            $_SESSION['email'] = $email; 
            header('Location: stock_management.php'); 
            exit();
        } else {
           
            echo "Incorrect password";
        }
    } else {
        
        echo "User not found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <header>
        <a href="https://www.autoliv.com/">
            <img src="Autoliv_logo_2.webp" alt="logo" height="50" width="100" >
        </a>
        <nav>
            <ul>
                <li><a href="home_page.html">Home Page</a></li>
                <li><a href="about_page.html">About</a></li>
                
            </ul>
        </nav>
        <a href="login.php" class="btn">Login</a>
    </header>

    <section class="login-section">
        <h1>Login</h1>
        <form action="" method="post">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            
            <button type="submit" class="btn-primary">Login</button>
        </form>
        
        <?php if (!empty($error)): ?>
            <p style="color: red; text-align: center;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
    </section>

    <footer></footer>
</body>
</html>

