<?php
require_once __DIR__ . '/../src/autoloader.php';
require_once '../src/auth.php';


$_SESSION = [];


session_destroy();


header("Location: index.php");
exit();
