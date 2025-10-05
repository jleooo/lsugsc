<?php
session_start();

// specified for admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: Admin_index.php");
    exit();
}

$masterPassword = "123"; // admin can change password here

$error = "";

if (isset($_POST['verify'])) {
    $password = $_POST['password'];

    if ($password === $masterPassword) {
        header("Location: adminhome.php");
        exit();
    } else {
        $error = "Incorrect Master Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GSO HelpDesk - Admin Verification</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.container {
    width: 350px; 
    padding: 40px;
    background: linear-gradient(135deg, #1f9158, #275850, #1c4440, #163a37);
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    text-align: center;
    color: white;
}

.container img {
    width: 200px;
    margin-bottom: 20px;
}

h2 {
    font-size: 28px;
    margin-bottom: 15px;
    font-weight: bold;
}

p {
    margin-bottom: 20px;
    font-size: 14px;
    color: #e0e0e0;
}

.input-container {
    position: relative;
    width: 100%;
    margin-bottom: 15px;
}

.input-container i {
    position: absolute;
    top: 50%;
    left: 10px;
    transform: translateY(-50%);
    color: #555;
    font-size: 18px;
}

.input-container input {
    width: 100%;
    padding: 12px 12px 12px 40px;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: #d9d9d9;
    color: #000;
    font-size: 16px;
    box-sizing: border-box;
}

button {
    width: 100%;
    padding: 12px;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    font-weight: bold;
    background: white;
    color: #1f9158;
    font-size: 16px;
    margin-top: 10px;
    transition: 0.3s;
}

button:hover {
    opacity: 0.9;
}

.error {
    color: red;
    font-size: 14px;
    margin-bottom: 15px;
}
</style>
</head>
<body>
<div class="container">
    <img src="img/LSULogo.png" alt="Logo">
    <h2>Admin Verification</h2>
    <p>For added security, please input your Master Password</p>
    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    <form method="POST">
        <div class="input-container">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" placeholder="Enter Master Password" required>
        </div>
        <button type="submit" name="verify">Verify</button>
    </form>
</div>
</body>
</html>
