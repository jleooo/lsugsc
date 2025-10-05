<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username']; 
$name = isset($_SESSION['name']) ? $_SESSION['name'] : $username;
$activePage = "concerns"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Concerns</title>
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

/* Navbar styling */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #163a37, #1c4440, #275850, #1f9158);
    padding: 15px 30px;
    color: white;
    box-shadow: 0 4px 6px rgba(0,0,0,0.3);
}

.navbar .links {
    display: flex;
    gap: 20px;
}

.navbar .links a {
    color: white;
    text-decoration: none;
    font-weight: bold;
    font-size: 16px;
    padding: 6px 12px;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.navbar .links a.active {
    background: #4ba06f;
    border: 1px solid #07491f;
    box-shadow: 0 4px 6px rgba(0,0,0,0.4);
}

.navbar .links a:hover {
    background: #107040;
}

/* Dropdown styling */
.dropdown {
    position: relative;
    display: flex;
    align-items: center;
    gap: 5px;
}

.dropdown .username {
    font-weight: bold;
    font-size: 16px;
    padding: 6px 12px;
}

.dropdown-toggle {
    cursor: pointer;
    font-size: 16px;
    padding: 6px 8px;
    border-radius: 5px;
    display: inline-block;
    color: white;
}

.dropdown-toggle:hover .dropdown-menu {
    display: block;
}

.dropdown-menu {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    min-width: 180px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    border-radius: 5px;
    overflow: hidden;
    z-index: 10;
}

.dropdown-menu a {
    display: block;
    padding: 12px 16px;
    text-decoration: none;
    color: #333;
    font-size: 14px;
}

.dropdown-menu a:hover {
    background: #f1f1f1;
}

/* Main content */
.main {
    padding: 40px;
    text-align: center;
}

.main h1 {
    font-size: 36px;
    color: #1f9158;
}
</style>
</head>
<body>

<div class="navbar">
    <div class="links">
        <a href="studentstaff_db.php" class="<?php echo ($activePage=="dashboard")?"active":""; ?>">Dashboard</a>
        <a href="studentstaff_newcon.php" class="<?php echo ($activePage=="newconcerns")?"active":""; ?>">Submit New Concerns</a>
        <a href="studentstaff_con.php" class="<?php echo ($activePage=="concerns")?"active":""; ?>">Concerns</a>
    </div>
    
    <div class="dropdown">
        <span class="username"><?php echo htmlspecialchars($name); ?></span>
        <span class="dropdown-toggle">▼
            <div class="dropdown-menu">
                <a href="#">Change Password</a>
                <a href="#">Archived Concerns</a>
                <a href="#">Help & Support</a>
                <a href="user_type.php">Logout</a>
            </div>
        </span>
    </div>
</div>

<div class="main">
    <h1>Concerns!</h1>
    <p>Mga Concerns</p>
</div>

</body>
</html>
