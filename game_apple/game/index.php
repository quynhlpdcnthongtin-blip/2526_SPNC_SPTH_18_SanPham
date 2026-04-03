<?php
session_start();
include("../config/db.php");
include("../includes/navbar.php");

if(!isset($_SESSION['user'])){
  header("Location: ../includes/login.php");
  exit();
}
?>

<link rel="stylesheet" href="../assets/css/index.css">

<div class="index-box">
  <a href="play.php" class="btn">Bắt đầu chơi</a><br>
  <a href="guide.php" class="btn">Hướng dẫn</a><br>
  <a href="leaderboard.php" class="btn">Bảng xếp hạng</a><br>
</div>