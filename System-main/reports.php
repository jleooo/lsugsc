<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit();
}
$username = $_SESSION['username']; 
$name = isset($_SESSION['name']) ? $_SESSION['name'] : $username;
$activePage = "reports"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports</title>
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

.filter-container {
    background: white;
    margin: 20px;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.table-container {
    background: white;
    margin: 20px;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.filter-row {
    display: flex;
    gap: 15px;
    align-items: end;
}

.filter-item {
    flex: 1;
}

.generate-btn {
    background: #1f9158;
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 5px;
    font-weight: bold;
}

.generate-btn:hover {
    background: #107040;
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

<div class="filter-container">
    <h4 class="mb-4">Report Filters</h4>
    <div class="filter-row">
        <div class="filter-item">
            <label class="form-label">Room</label>
            <select class="form-select">
                <option value="">All Rooms</option>
                <option value="101">Room 101</option>
                <option value="102">Room 102</option>
                <option value="103">Room 103</option>
            </select>
        </div>
        <div class="filter-item">
            <label class="form-label">Date From</label>
            <input type="date" class="form-control">
        </div>
        <div class="filter-item">
            <label class="form-label">Date To</label>
            <input type="date" class="form-control">
        </div>
        <div class="filter-item">
            <label class="form-label">Status</label>
            <select class="form-select">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="inprogress">In Progress</option>
                <option value="completed">Completed</option>
            </select>
        </div>
        <div class="filter-item">
            <button class="btn generate-btn" onclick="generateReport()">Generate</button>
        </div>
    </div>
</div>

<div class="table-container">
    <table id="reportsTable" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Room</th>
                <th>Type</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Reported By</th>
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
                <td>Technician 1</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Flickering Lights</td>
                <td>Room 102</td>
                <td>Facility</td>
                <td>Medium</td>
                <td>In Progress</td>
                <td>Jane Smith</td>
                <td>Technician 2</td>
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
    $('#reportsTable').DataTable();
});

function generateReport() {
    window.open('report_view.php', '_blank');
}
</script>

</body>
</html>