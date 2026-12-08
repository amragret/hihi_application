<?php
require_once '../src/auth.php';


$_SESSION = [];


session_destroy();


header("Location: index.php");
exit();
