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
<title>Report View</title>
<!-- Bootstrap 5.3.2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: white;
}

.header-info {
    display: flex;
    justify-content: space-between;
    margin: 30px 0;
    padding: 0 20px;
}

.info-box {
    border: 2px solid #163a37;
    border-radius: 10px;
    padding: 15px;
    text-align: center;
    flex: 1;
    margin: 0 10px;
    background: #f8f9fa;
}

.info-box h5 {
    margin: 0;
    color: #163a37;
    font-weight: bold;
}

.table-container {
    margin: 20px;
}

.btn-group {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin: 30px 0;
}

@media print {
    .btn-group {
        display: none;
    }
}
</style>
</head>
<body>

<div class="header-info">
    <div class="info-box">
        <h5>Main Building</h5>
    </div>
    <div class="info-box">
        <h5><?php echo date('F j, Y'); ?></h5>
    </div>
    <div class="info-box">
        <h5>All Status Report</h5>
    </div>
</div>

<div class="table-container">
    <table id="reportViewTable" class="table table-striped table-bordered" style="width:100%">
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

<div class="btn-group">
    <button class="btn btn-secondary" onclick="window.location.href='reports.php'">Return</button>
    <button class="btn btn-primary" onclick="window.print()">Print</button>
</div>

<!-- Bootstrap 5.3.2 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#reportViewTable').DataTable({
        paging: false,
        searching: false,
        info: false
    });
});
</script>

</body>
</html>