<?php require 'config/app.php';
session_destroy();
header('Location: index.php');
exit;
