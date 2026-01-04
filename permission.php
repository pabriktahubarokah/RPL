<?php
require_once '../config/koneksi.php';

function cek_permission($permission){
    $id_role = $_SESSION['id_role'];
    $q = mysqli_query($GLOBALS['conn'],"
        SELECT * FROM role_permissions rp
        JOIN permissions p ON rp.id_permission=p.id_permission
        WHERE rp.id_role='$id_role'
        AND p.nama_permission='$permission'
    ");
    if(mysqli_num_rows($q)==0){
        echo "Akses ditolak";
        exit;
    }
}
