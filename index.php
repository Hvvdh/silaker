<?php
/**
 * SILAKER - Index/Entry Point
 */
require_once __DIR__ . '/config/auth.php';

// Redirect based on login status
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/pages/dashboard.php');
} else {
    header('Location: ' . BASE_URL . '/login.php');
}
exit();
