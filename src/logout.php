<?php
session_start();

$user_role = $_SESSION['role'] ?? $_SESSION['ROLE'] ?? '';
$is_admin = (strtolower($user_role) === 'admin');

session_unset();
session_destroy();

if ($is_admin) {
    header('Location: ../admin/login_admin.php');
} else {
    header('Location: login.php');
}
exit;
?>
