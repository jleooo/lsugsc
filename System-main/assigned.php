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
<title>Assign Concern</title>
<!-- Bootstrap 5.3.2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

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
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.4);
}
.navbar .links a:hover {
    background: #107040;
}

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
    position: relative;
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

.form-container {
    background: white;
    margin: 20px;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.info-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #dee2e6;
}

.info-item {
    flex: 1;
    padding: 0 15px;
}

.form-card {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 25px;
    margin-top: 20px;
    border: 1px solid #dee2e6;
}

.btn-group {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin-top: 20px;
}
</style>
</head>
<body>

<div class="navbar">
    <div class="links">
        <a href="studentstaff_db.php" class="<?php echo ($activePage=="dashboard")?"active":""; ?>">Dashboard</a>
        <a href="concerns.php" class="<?php echo ($activePage=="concerns")?"active":""; ?>">Concerns</a>
        <a href="reports.php" class="<?php echo ($activePage=="reports")?"active":""; ?>">Reports</a>
        <a href="feedback.php" class="<?php echo ($activePage=="feedback")?"active":""; ?>">Feedback</a>
    </div>
    <div class="dropdown">
        <span class="username"><?php echo htmlspecialchars($name); ?></span>
        <span class="dropdown-toggle">▼
            <div class="dropdown-menu">
                <a href="#">Change Password</a>
                <a href="#">Archived Concerns</a>
                <a href="#">Help & Support</a>
                <a href="index.php">Logout</a>
            </div>
        </span>
    </div>
</div>

<div class="form-container">
    <div class="info-row">
        <div class="info-item">
            <strong>Reported By:</strong>
            <div class="form-control">John Doe</div>
        </div>
        <div class="info-item">
            <strong>Assigned:</strong>
            <select class="form-select">
                <option value="">Select Person</option>
                <option value="tech1">Technician 1</option>
                <option value="tech2">Technician 2</option>
                <option value="tech3">Technician 3</option>
            </select>
        </div>
    </div>
    
    <div class="info-row">
        <div class="info-item">
            <strong>ID:</strong>
            <div class="form-control">#001</div>
        </div>
        <div class="info-item">
            <strong>Status:</strong>
            <select class="form-select">
                <option value="pending">Pending</option>
                <option value="inprogress">In Progress</option>
                <option value="completed">Completed</option>
            </select>
        </div>
    </div>
    
    <div class="form-card">
        <h5 class="mb-4">October 26, 2024</h5>
        
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Concern Title:</strong>
                <div class="form-control">Broken Air Conditioner</div>
            </div>
            <div class="col-md-6">
                <strong>Room:</strong>
                <div class="form-control">Room 101</div>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Problem Type:</strong>
                <div class="form-control">Equipment</div>
            </div>
            <div class="col-md-6">
                <strong>Equipment/Facility:</strong>
                <div class="form-control">Air Conditioner</div>
            </div>
        </div>
        
        <div class="mb-3">
            <strong>Priority:</strong>
            <div class="form-control">High</div>
        </div>
        
        <div class="mb-3">
            <strong>Description:</strong>
            <div class="form-control" style="height: 100px;">The air conditioner in Room 101 is not cooling properly and making strange noises.</div>
        </div>
        
        <div class="mb-3">
            <strong>Attachment:</strong>
            <div class="form-control">ac_photo.jpg</div>
        </div>
    </div>
    
    <div class="btn-group">
        <button class="btn btn-secondary" onclick="window.location.href='concerns.php'">Return</button>
        <button class="btn btn-primary" onclick="updateConcern()">Update</button>
    </div>
</div>

<!-- Bootstrap 5.3.2 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

<script>
function updateConcern() {
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: 'Concern has been updated successfully!',
        confirmButtonColor: '#1f9158'
    }).then(() => {
        window.location.href = 'concerns.php';
    });
}
</script>

</body>
</html>