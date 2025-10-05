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
<!-- Bootstrap 5.3.2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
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

.header-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 30px;
    background: white;
    margin: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.realtime-clock {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    padding: 8px 15px;
    border-radius: 5px;
    font-weight: bold;
}

.table-container {
    background: white;
    margin: 20px;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>
</head>
<body>

<div class="navbar">
    <div class="links">
        <a href="admin.php" class="<?php echo ($activePage=="dashboard")?"active":""; ?>">Dashboard</a>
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

<div class="header-container">
    <h2>Concerns</h2>
    <div class="realtime-clock" id="currentDateTime"></div>
</div>

<div class="table-container">
    <table id="concernsTable" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Room</th>
                <th>Type</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Reported</th>
                <th>Assigned</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Broken Air Conditioner</td>
                <td>Room 101</td>
                <td>Equipment</td>
                <td>High</td>
                <td>Pending</td>
                <td>John Doe</td>
                <td><button class="btn btn-primary btn-sm" onclick="window.location.href='assigned.php'">Click to Add Person</button></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Flickering Lights</td>
                <td>Room 102</td>
                <td>Facility</td>
                <td>Medium</td>
                <td>In Progress</td>
                <td>Jane Smith</td>
                <td><button class="btn btn-primary btn-sm" onclick="window.location.href='assigned.php'">Click to Add Person</button></td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Bootstrap 5.3.2 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
// Initialize DataTable
$(document).ready(function() {
    $('#concernsTable').DataTable();
});

// Real-time clock
function updateDateTime() {
    const now = new Date();
    const options = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    };
    const dateTimeString = now.toLocaleDateString('en-US', options);
    document.getElementById('currentDateTime').textContent = dateTimeString;
}

updateDateTime();
setInterval(updateDateTime, 1000);
</script>

</body>
</html>