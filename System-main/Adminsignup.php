<?php
session_start();
include 'config.php';

$role = isset($_GET['role']) ? $_GET['role'] : 'admin';
$roleTitle = ucfirst(str_replace("_", " ", $role));

if (isset($_POST['signup'])) {
    $name             = $_POST['name'];
    $username         = $_POST['username'];
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role             = $_POST['role'];

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match');</script>";
    } else {
        $check = $conn->query("SELECT * FROM user WHERE username='$username'");
        if ($check->num_rows > 0) {
            echo "<script>alert('Username already exists');</script>";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("INSERT INTO user (name, username, password, role) 
                          VALUES ('$name','$username','$hashed','$role')");
            echo "<script>alert('Registration successful! You can now login'); window.location='Admin_index.php?role=$role';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GSO HelpDesk - Admin Sign Up</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: Arial;
    background: #f4f4f4;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.container {
    display: flex;
    width: 800px;
    height: 450px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    overflow: hidden;
}
.left {
    flex: 1;
    background: linear-gradient(135deg, #1f9158, #275850, #1c4440, #163a37);
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 20px;
}
.left img {
    width: 120px;
    margin-bottom: 20px;
}
.left h2 {
    -webkit-text-fill-color: white;
}
.right {
    flex: 1;
    padding: 40px;
    position: relative;
    overflow: hidden;
}
.form {
    position: relative;
    display: flex;
    flex-direction: column;
    opacity: 1;
    width: 100%;
    transition: all 0.5s ease;
}
h2 {
    font-size: 28px;
    margin-bottom: 20px;
    font-weight: bold;
    background: linear-gradient(135deg, #007a33, #0a4f38, #03391e);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-align: center;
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
    box-sizing: border-box;
}
button {
    width: 100%;
    padding: 12px;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    font-weight: bold;
    background: linear-gradient(135deg, #1f9158, #275850, #1c4440, #163a37);
    color: white;
}
button:hover { opacity: 0.9; }
.toggle {
    margin-top: 10px;
    font-size: 14px;
    text-align: center;
}
.toggle a {
    color: #007a33;
    text-decoration: none;
    font-weight: bold;
}
</style>
</head>
<body>
<div class="container">
  <div class="left">
    <img src="img/LSU-Ozamiz_Seal-removebg-preview (1).png" alt="Logo">
    <h2>GSO HelpDesk</h2>
  </div>
  <div class="right">
    <div class="form">
      <h2><?php echo $roleTitle; ?> Sign Up</h2>
      <form method="POST">
        <div class="input-container">
          <i class="fa-solid fa-user"></i>
          <input type="text" name="name" placeholder="Name" required>
        </div>
        <div class="input-container">
          <i class="fa-solid fa-circle-user"></i>
          <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-container">
          <i class="fa-solid fa-lock"></i>
          <input type="password" name="password" placeholder="Password" required>
        </div>
        <div class="input-container">
          <i class="fa-solid fa-lock"></i>
          <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        </div>
        <input type="hidden" name="role" value="<?php echo $role; ?>">
        <button type="submit" name="signup">Sign Up</button>
      </form>
      <div class="toggle">
        Already have an account? <a href="Admin_index.php?role=<?php echo $role; ?>">Login</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
