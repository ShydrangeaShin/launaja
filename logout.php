<?php
session_start();
session_destroy();
header("Location: /launaja/login.php");
exit;