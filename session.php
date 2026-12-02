<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
function isAdmin() { return isset($_SESSION['user_id']) && ($_SESSION['user_role'] ?? '') === 'admin'; }
