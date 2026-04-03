<?php
session_start();
include("../config/db.php");
include("../includes/navbar.php"); 

$score = intval($_GET['score']);
$time  = intval($_GET['time']);
$user  = $_SESSION['user'];

mysqli_query($conn,"
  INSERT INTO scores (username, score, play_time)
  VALUES ('$user', '$score', '$time')
");
?>

<link rel="stylesheet" href="../assets/css/save_score.css">

<div class="result-box">
  <h2>KẾT THÚC TRÒ CHƠI</h2>

  <p>Điểm: <b><?php echo $score; ?></b></p>
  <p>Thời gian chơi: <b><?php echo $time; ?> giây</b></p>

  <a href="leaderboard.php" class="btn">Xem bảng xếp hạng</a>
</div>