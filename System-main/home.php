<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome</title>
<style>
body {
    font-family: Arial;
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #163a37, #1c4440, #275850, #1f9158);
    color: white;
    flex-direction: column;
    text-align: center;
}

img {
    width: 150px;
    margin-bottom: 30px;
}

h1 {
    font-size: 48px;
    margin-bottom: 40px;
}

button {
    width: auto;
    padding: 12px 30px;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    font-weight: bold;
    background: #0d4d2d;   
    color: white; 
    font-size: 16px;
    transition: background 0.3s ease; 
}

button:hover {
    background: #165334ff;  
}
</style>
</head>
<body>
    <img src="img\LSU-Ozamiz_Seal-removebg-preview (1).png" alt="Logo">
    <h1>Welcome!</h1>
    <button onclick="location.href='studentstaff_db.php'">Proceed</button>
</body>
</html>
