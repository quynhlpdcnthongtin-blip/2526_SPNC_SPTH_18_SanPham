<?php
session_start();
include("../config/db.php");

$msg = "";
$msgType = "";

if(isset($_SESSION['user'])){
  header("Location: ../game/index.php");
  exit();
}

if(isset($_POST['login'])){
  $u = $_POST['username'];
  $p = md5($_POST['password']);

  $q = mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");
  
  if(mysqli_num_rows($q)){
    $row = mysqli_fetch_assoc($q);

    $_SESSION['user'] = $row['username'];
    $_SESSION['role'] = $row['role'];

    if($row['role'] == 'admin'){
      header("Location: ../admin/index.php");
    } else {
      header("Location: ../game/index.php");
    }
    exit();
  } else {
    $msg = "Sai tài khoản hoặc mật khẩu!";
    $msgType = "error";
  }
}
?>

<link rel="stylesheet" href="../assets/css/login.css">

  <?php if($msg): ?>
    <div class="alert <?php echo $msgType; ?>">
      <?php echo $msg; ?>
    </div>
  <?php endif; ?>

<div class="login-box">
  <h2>Đăng nhập</h2>

  <form method="post">
    <div class="username-box">
      <input name="username" placeholder="Tên đăng nhập" required><br>
    </div>

    <div class="password-box">
      <input id="password" name="password" type="password" placeholder="Mật khẩu" required>
      <span onclick="togglePass()" class="toggle">👁</span>
    </div>

    <button name="login">Đăng nhập</button>
  </form>

  <p class="register-text">
    Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
  </p>
</div>

<script>
function togglePass(){
  let input = document.getElementById("password");

  if(input.type === "password"){
    input.type = "text";
  } else {
    input.type = "password";
  }
}

setTimeout(()=>{
  let alert = document.querySelector(".alert");
  if(alert) alert.style.display = "none";
},3000);

</script>