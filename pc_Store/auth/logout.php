<?php
include "../core/sessions.php";
session_start();
sessionRemove('user');
session_destroy();
header("location:login.php");
?>