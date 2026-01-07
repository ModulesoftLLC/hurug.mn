<?php
/**
 * Админ гарах
 * Admin Logout
 */

require_once '../includes/functions.php';

// Session устгах
session_destroy();

// Нэвтрэх хуудас руу
header('Location: login.php');
exit;

