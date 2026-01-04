<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =========================
   CEK LOGIN
========================= */
function auth_check() {
    if (!isset($_SESSION['id_user'])) {
        header("Location: /inventaris/auth/login.php");
        exit;
    }
}

/* =========================
   CEK ROLE
========================= */
function only_role($role_id) {
    auth_check();

    if (!isset($_SESSION['id_role'])) {
        echo "Session role tidak ditemukan";
        exit;
    }

    if ($_SESSION['id_role'] != $role_id) {
        echo "Akses ditolak";
        exit;
    }
}
