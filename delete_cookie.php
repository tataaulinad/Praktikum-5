<?php
setcookie("user", "", time() - 3600, "/"); // Set waktu ke masa lalu

echo "Cookie telah dihapus.";
?>