<?php
/**
 * File untuk mencegah akses langsung ke folder uploads
 */
header("HTTP/1.0 403 Forbidden");
exit("Access Denied");
?>

