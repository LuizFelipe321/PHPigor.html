<?php
session_start();
session_unset();
session_destroy();
setcookie('usuario_email', '', time() - 3600, "/");
header("Location: login.html");
exit;
?>