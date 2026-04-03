<?php 
  session_start();
  include("../config/db.php");
  include("../includes/navbar.php");
?>

<link rel="stylesheet" href="../assets/css/navbar.css">  
<link rel="stylesheet" href="/game_apple/assets/css/admin_id.css">

<div class="index-box">
  <a href="users.php" class="btn">Quản lý học sinh</a><br>
  <a href="questions.php" class="btn">Quản lý câu hỏi</a><br>
  <a href="../game/leaderboard.php" class="btn"> Bảng xếp hạng</a><br>
</div>