<?php
require_once './inc/Sessions.php';
Session::start();
Session::destroy();
header('Location: login.php');
exit;
?>