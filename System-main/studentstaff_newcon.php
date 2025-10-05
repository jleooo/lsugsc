<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username']; 
$name = isset($_SESSION['name']) ? $_SESSION['name'] : $username;
$activePage = "newconcerns"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Submit New Concerns</title>
<!-- Bootstrap 5.3.2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

/* Navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #163a37, #1c4440, #275850, #1f9158);
    padding: 15px 30px;
    color: white;
}

.navbar h2 {
    margin: 0;
    font-size: 20px;
}

.return-btn {
    background: #107040;
    color: white;
    padding: 8px 14px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

.return-btn:hover {
    background: #07532e;
}

/* Date with white box */
.date-display {
    text-align: right;
    margin: 10px 30px;
    font-weight: bold;
}

.date-display span {
    background: white;
    border: 1px solid black;
    padding: 5px 10px;
    border-radius: 4px;
}

/* Form Card */
.form-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    padding: 30px;
    margin: 20px auto;
}

.submit-btn {
    width: 100%;
    padding: 12px;
    background: #1f9158;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 10px;
}

.submit-btn:hover {
    background: #107040;
}
</style>
</head>
<body>

<div class="navbar">
    <h2>Submit New Concerns</h2>
    <button class="return-btn" onclick="window.location.href='studentstaff_db.php'">Return</button>
</div>

<div class="date-display">
    <span id="currentDateTime"><?php echo date("F j, Y"); ?></span>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="form-card">
                <form action="submit_concern_process.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Concern Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="room" class="form-label">Room</label>
                        <select class="form-select" id="room" name="room">
                            <option value="">Select a room</option>
                            <option value="Room 101">Room 101</option>
                            <option value="Room 102">Room 102</option>
                            <option value="Room 103">Room 103</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="equipment" class="form-label">Equipment / Facility</label>
                        <select class="form-select" id="equipment" name="equipment">
                            <option value="">Select equipment/facility</option>
                            <option value="AC">Air Conditioner</option>
                            <option value="Electric Fan">Electric Fan</option>
                            <option value="Chair">Chair</option>
                            <option value="Lights">Lights</option>
                            <option value="Outlet">Outlet</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="problem_type" class="form-label">Problem Type</label>
                        <select class="form-select" id="problem_type" name="problem_type">
                            <option value="Equipment">Equipment</option>
                            <option value="Facility">Facility</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="priority" class="form-label">Priority</label>
                        <select class="form-select" id="priority" name="priority">
                            <option value="">Select priority</option>
                            <option value="Low">Low</option>
                            <option value="Medium">Medium</option>
                            <option value="High">High</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="attachment" class="form-label">Attachment (Photo/Video)</label>
                        <input type="file" class="form-control" id="attachment" name="attachment">
                    </div>

                    <button type="submit" class="submit-btn">Submit Concern</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5.3.2 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Function to update date and time in real-time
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

// Update immediately when page loads
updateDateTime();

// Update every second
setInterval(updateDateTime, 1000);
</script>

</body>
</html>