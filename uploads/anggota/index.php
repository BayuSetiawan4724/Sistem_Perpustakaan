<?php
/**
 * File untuk mencegah akses langsung ke folder uploads/anggota
 */
header("HTTP/1.0 403 Forbidden");
exit("Access Denied");
?>

