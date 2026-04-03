<?php 
  session_start();
  include("../config/db.php");
  include("../includes/navbar.php");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Hứng Táo</title>
  <link rel="stylesheet" href="../assets/css/play.css?v=<?php echo time(); ?>">
</head>
<body>

<span id="score">Điểm: 0</span>
<span id="play_time">Thời gian: 0</span>

<div id="game">
  <div id="basket"></div>
</div>

<div id="questionBox" style="display:none;">
  <p id="questionText"></p>

  <div id="answers">
    <button id="btnA" onclick="answer('a')"></button>
    <button id="btnB" onclick="answer('b')"></button>
    <button id="btnC" onclick="answer('c')"></button>
    <button id="btnD" onclick="answer('d')"></button>
  </div>
</div>

<script src="../assets/js/game.js"></script>

<audio id="bgMusic" loop>
  <source src="../assets/sounds/bg.mp3" type="audio/mpeg">
</audio>

<audio id="correctSound">
  <source src="../assets/sounds/correct.mp3" type="audio/mpeg">
</audio>

<audio id="wrongSound">
  <source src="../assets/sounds/wrong.mp3" type="audio/mpeg">
</audio>
</body>
</html>