<?php
session_start();
require_once("config.php");
require_once("helpers/auth.php");

$modul = $_GET["modul"] ?? "dashboard";
$proses = $_GET["proses"] ?? "index";


if (!is_login() && $modul !== "auth") {
    header("Location: index.php?modul=auth");
    exit();
}

$controllerPath = "./controller/" . $modul . ".php";

if (file_exists($controllerPath)) {
    include($controllerPath);
    
    if (function_exists($proses)) {
        call_user_func($proses);
    } else {
        
        echo "Fungsi '$proses' tidak ditemukan di modul '$modul'.";
    }
} else {
    
    header("Location: index.php?modul=dashboard");
    exit();
}