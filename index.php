<?php
require_once "core/Controller.php";
require_once "controller/HomeController.php"; 

$home = new HomeController();
$home->index();