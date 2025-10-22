<?php
// Database configuration
$host = 'localhost';
$dbname = 'reddify_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start session
session_start();

// Helper function to get time ago
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'now';
    if ($time < 3600) return floor($time/60) . 'm';
    if ($time < 86400) return floor($time/3600) . 'h';
    if ($time < 2592000) return floor($time/86400) . 'd';
    if ($time < 31536000) return floor($time/2592000) . 'mo';
    return floor($time/31536000) . 'y';
}

// Helper function to format numbers
function formatNumber($num) {
    if ($num >= 1000000) {
        return round($num/1000000, 1) . 'M';
    } elseif ($num >= 1000) {
        return round($num/1000, 1) . 'k';
    }
    return $num;
}

// Helper function to get user karma
function getUserKarma($user_id, $pdo) {
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(p.votes), 0) as post_karma
        FROM posts p 
        WHERE p.user_id = ?
    ");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['post_karma'] ?? 0;
}
?>
