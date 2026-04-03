<?php 
session_start();
include("../config/db.php");
include("../includes/navbar.php");
?>

<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8">
    <title>Hứng táo</title>
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/leaderboard.css">
  </head>
  
  <body>
    <div class="table-box">
    <h2>BẢNG XẾP HẠNG</h2>
    
    <form method="get">
      Lớp: <input type="text" name="class" placeholder="VD: 7A1"
            value="<?php echo $_GET['class'] ?? '' ?>">
      Trường: <input type="text" name="school" placeholder="Tên trường"
            value="<?php echo $_GET['school'] ?? '' ?>">
      <button type="submit">Tìm kiếm</button>
    </form><br>
    
    <table>
      <tr>
        <th>Hạng</th>
        <th>Tên</th>
        <th>Lớp</th>
        <th>Trường</th>
        <th>Điểm</th>
        <th>Thời gian (giây)</th>
        <th>Ngày chơi</th>
      </tr>

      <?php
      $i = 1;

      $where = "WHERE 1=1";

      if(!empty($_GET['class'])){
        $class = mysqli_real_escape_string($conn, $_GET['class']);
        $where .= " AND u.class = '$class'";
      }

      if(!empty($_GET['school'])){
        $school = mysqli_real_escape_string($conn, $_GET['school']);
        $where .= " AND u.school LIKE '%$school%'";
      }

      $q = mysqli_query($conn,"
        SELECT s.username, u.class, u.school, s.score, s.play_time, s.created_at
        FROM scores s
        JOIN users u ON s.username = u.username
        $where
        ORDER BY s.score DESC, s.play_time ASC, s.created_at DESC
        LIMIT 50
      ");

      while($r = mysqli_fetch_assoc($q)){

        $classRow = "";
        if($i == 1) $classRow = "top1";
        elseif($i == 2) $classRow = "top2";
        elseif($i == 3) $classRow = "top3";

        echo "<tr class='$classRow'>
          <td>$i</td>
          <td>{$r['username']}</td>
          <td>{$r['class']}</td>
          <td>{$r['school']}</td>
          <td>{$r['score']}</td>
          <td>{$r['play_time']}</td>
          <td>".date("d/m/Y H:i", strtotime($r['created_at']))."</td>
        </tr>";

        $i++;
      }
      ?>
    </table>
    </div>
  </body>
</html>