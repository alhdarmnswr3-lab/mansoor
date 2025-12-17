<?php
// Helper Functions

function redirect($url) {
    header("Location: $url");
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function getSetting($pdo, $key) {
    $stmt = $pdo->prepare("SELECT $key FROM settings LIMIT 1");
    $stmt->execute();
    return $stmt->fetchColumn();
}
?>
