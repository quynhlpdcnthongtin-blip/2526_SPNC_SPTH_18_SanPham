<?php
if(!isset($_SESSION)) session_start();

$backLink = "/game_apple/game/index.php";
if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){
    $backLink = "/game_apple/admin/index.php";
}
?>
<link rel="stylesheet" href="../assets/css/navbar.css">  

<div class="navbar">
  <div class="nav-left">
    <img src="../assets/images/lg.png" class="logo">
  </div>
  <div>
    <a href="../user/profile.php" class="btn"><?php echo $_SESSION['user']; ?></a>
    <a href="#" id="soundBtn" onclick="toggleSound()" class="btn">🔊</a>
    <a href="<?php echo $backLink; ?>" class="btn">Quay lại</a>
    <a href="/game_apple/includes/logout.php" class="btn">Đăng xuất</a>
  </div>
</div>

<script>
function updateSoundIcon(){
  let sound = localStorage.getItem("sound");
  let btn = document.getElementById("soundBtn");

  btn.innerText = (sound === "off") ? "🔇" : "🔊";
}

function toggleSound(){
  let sound = localStorage.getItem("sound");
  let bg = document.getElementById("bgMusic");

  if(sound === "off"){
    localStorage.setItem("sound","on");

    if(bg){
      bg.volume = 0.3;
      bg.play().catch(()=>{});
    }

  } else {
    localStorage.setItem("sound","off");

    if(bg){
      bg.pause();
    }
  }

  updateSoundIcon();
}

document.addEventListener("DOMContentLoaded", updateSoundIcon);
</script>