<?php
require_once __DIR__ . '/../includes/auth.php';
logout();
session_name(SESSION_NAME);
session_start();
set_flash('success', 'You have been logged out.');
header('Location: login.php');
exit;
