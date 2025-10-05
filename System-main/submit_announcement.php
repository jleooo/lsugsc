<?php
session_start();
if(!isset($_SESSION['username'])){
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $details = trim($_POST['details'] ?? '');
    
    if(empty($title) || empty($details)) {
        echo json_encode(['success' => false, 'message' => 'Title and details are required']);
        exit();
    }
    
    // Save to database or file - for now, we'll use a JSON file as example
    $announcement = [
        'id' => uniqid(),
        'title' => $title,
        'details' => $details,
        'date' => date('F j, Y g:i A'),
        'author' => $_SESSION['username']
    ];
    
    // Read existing announcements
    $announcements = [];
    if(file_exists('announcements.json')) {
        $announcements = json_decode(file_get_contents('announcements.json'), true) ?? [];
    }
    
    // Add new announcement
    array_unshift($announcements, $announcement);
    
    // Save back to file
    if(file_put_contents('announcements.json', json_encode($announcements, JSON_PRETTY_PRINT))) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save announcement']);
    }
}
?>