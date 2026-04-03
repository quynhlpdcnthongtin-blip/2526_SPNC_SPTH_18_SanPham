<?php
session_start();
include("../config/db.php");
include("../includes/navbar.php");

if(!isset($_SESSION['user'])){
  header("Location: ../includes/login.php");
  exit();
}

$u = $_SESSION['user'];

if(isset($_POST['update_info'])){
  $class  = $_POST['class'];
  $school = $_POST['school'];

  mysqli_query($conn,"
    UPDATE users 
    SET class='$class', school='$school'
    WHERE username='$u'
  ");
}
$msg = "";
$msg = "";
$msgType = "";

if(isset($_POST['change_pass'])){
  $old_pass = $_POST['old_pass'];
  $new_pass = $_POST['new_pass'];

  if(strlen($new_pass) < 6){
    $msg = "Mật khẩu phải có ít nhất 6 ký tự!";
    $msgType = "error";
  } else {

    $old = md5($old_pass);
    $new = md5($new_pass);

    $check = mysqli_query($conn,"
      SELECT * FROM users 
      WHERE username='$u' AND password='$old'
    ");

    if(mysqli_num_rows($check) > 0){
      mysqli_query($conn,"
        UPDATE users 
        SET password='$new'
        WHERE username='$u'
      ");
      $msg = "Đổi mật khẩu thành công!";
      $msgType = "success";
    } else {
      $msg = "Mật khẩu cũ không đúng!";
      $msgType = "error";
    }
  }
}

$q = mysqli_query($conn,"SELECT * FROM users WHERE username='$u'");
$user = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thông tin người dùng</title>
  <link rel="stylesheet" href="../assets/css/profile.css">
</head>
<body>

<h2>👤 THÔNG TIN NGƯỜI DÙNG</h2>

<div class="box">
  <p><b>Tên:</b> <?php echo $user['username']; ?></p>
</div>

<div class="box">
  <h3>Cập nhật thông tin</h3>
  <form method="post">
    <h4>Lớp</h4>
    <input name="class" placeholder="Lớp"
      value="<?php echo $user['class']; ?>"><br>
    <h4>Trường</h4>
    <input name="school" placeholder="Trường"
      value="<?php echo $user['school']; ?>"><br>

    <button name="update_info">Lưu</button>
  </form>
</div>

<div class="box">
  <h3>Đổi mật khẩu</h3>

  <?php 
if($msg){
  echo "<p class='msg $msgType'>$msg</p>";
}
?>
<form method="post">
  <div class="password-box">
  <input type="password" id="old_pass" name="old_pass" placeholder="Mật khẩu cũ" required>
  <span onclick="togglePass('old_pass')" class="toggle">👁</span>
</div>

<div class="password-box">
  <input type="password" id="new_pass" name="new_pass" placeholder="Mật khẩu mới" required minlength="6">
  <span onclick="togglePass('new_pass')" class="toggle">👁</span>
</div>
  <button name="change_pass">Lưu</button>
</form>
</div><br>

<div class="box">
  <h3>Lịch sử chơi</h3>

  <table>
    <tr>
      <th>Lần</th>
      <th>Điểm</th>
      <th>Thời gian (s)</th>
      <th>Ngày chơi</th>
    </tr>

    <?php
    $i = 1;

    $history = mysqli_query($conn,"
      SELECT * FROM scores
      WHERE username='$u'
      ORDER BY created_at
      LIMIT 10
    ");

    while($row = mysqli_fetch_assoc($history)){
      echo "<tr>
        <td>$i</td>
        <td>{$row['score']}</td>
        <td>{$row['play_time']}</td>
        <td>".date("d/m/Y H:i", strtotime($row['created_at']))."</td>
      </tr>";
      $i++;
    }
    ?>
  </table>
</div>

<script>
function togglePass(id){
  let input = document.getElementById(id);

  if(input.type === "password"){
    input.type = "text";
  } else {
    input.type = "password";
  }
}
</script>

</body>
</html>
