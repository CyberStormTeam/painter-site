<?php require 'config.php';require 'art.php';
$p=$_GET['p']??'home';
$T=['home'=>'خانه','works'=>'آثار','work'=>'اثر','about'=>'زندگی‌نامه','resume'=>'رزومه','contact'=>'ارتباط','404'=>'یافت نشد'];
if(!isset($T[$p])){$p='404';http_response_code(404);}
$title=$T[$p];$works=load('works');
include 'inc/header.php';include __DIR__."/pages/$p.php";include 'inc/footer.php';
