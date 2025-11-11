<?php
if (!isset($_SESSION['admin_id'])) {
    header('Location: /admin/login.php');
    exit;
}

function hasRole($roles = []) {
    return isset($_SESSION['admin_role']) && in_array($_SESSION['admin_role'], $roles);
}
?>