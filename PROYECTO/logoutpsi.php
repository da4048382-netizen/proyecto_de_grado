<?php
session_start();
session_unset(); 
session_destroy(); 
header("Location: loginpsi.php"); 
exit();
?>