<?php
require_once('session.php');
if (!isAdmin()) { header('Location: unauthorizedaccess.php'); exit(); }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    http_response_code(403); exit('Invalid request.');
}
