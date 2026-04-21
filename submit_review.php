<?php
session_start();
require_once 'config/db.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $user_name = $_SESSION['name'];
    $user_email = $_SESSION['email'];
    $rating = $_POST['rating'];
    $title = $_POST['title'];
    $review = $_POST['review'];
    $tags = isset($_POST['tags']) ? implode(',', $_POST['tags']) : '';
    
    // Validate
    if(empty($rating) || empty($title) || empty($review)) {
        $_SESSION['review_error'] = "Please fill all required fields!";
        header("Location: reviews.php");
        exit();
    }
    
    // Insert review
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, user_name, user_email, rating, title, review, tags, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$user_id, $user_name, $user_email, $rating, $title, $review, $tags]);
    
    $_SESSION['review_success'] = "Thank you for your review! It will be published after admin approval.";
    header("Location: reviews.php");
    exit();
} else {
    header("Location: reviews.php");
    exit();
}
?>