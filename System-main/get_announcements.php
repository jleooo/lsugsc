<?php
session_start();
header('Content-Type: application/json');

$announcements = [];
if(file_exists('announcements.json')) {
    $announcements = json_decode(file_get_contents('announcements.json'), true) ?? [];
}

// Return only the latest 5 announcements
$latestAnnouncements = array_slice($announcements, 0, 5);
echo json_encode($latestAnnouncements);
?>