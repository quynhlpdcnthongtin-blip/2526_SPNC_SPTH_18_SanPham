<?php
session_start();
include("../config/db.php");
?>

<link rel="stylesheet" href="/game_apple/assets/css/reg.css">

<div class="reg-box">
<h2>Đăng ký</h2>
<form method="post">
  <input name="username" placeholder="Tên đăng nhập" required><br>
  
  <input name="password" type="password" placeholder="Mật khẩu (ít nhất 6 ký tự)" required><br>
  
  <input name="class" placeholder="Lớp (VD: 7A1)" required><br>
  
  <input name="school" placeholder="Trường học" required><br>
  
  <button name="reg">Đăng ký</button>
</form>
</div>

<?php
if(isset($_POST['reg'])){
  $u = $_POST['username'];
  $p = $_POST['password'];
  $class = $_POST['class'];
  $school = $_POST['school'];

  // Kiểm tra mật khẩu
  if(strlen($p) < 6){
    echo "Mật khẩu phải ít nhất 6 ký tự!";
    exit();
  }

  $check = mysqli_query($conn,"SELECT * FROM users WHERE username='$u'");
  if(mysqli_num_rows($check)){
    echo "Tên đăng nhập đã tồn tại!";
    exit();
  }

  $pass = md5($p);
  mysqli_query($conn,"INSERT INTO users(username,password,class,school) 
  VALUES('$u','$pass','$class','$school')");

  header("Location: login.php");
  exit();
}
?>