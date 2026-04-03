<?php 
session_start(); 
include("../config/db.php");
include("../includes/navbar.php");

if(isset($_GET['delete'])){
  $id = intval($_GET['delete']);
  mysqli_query($conn,"DELETE FROM users WHERE id=$id AND role='student'");
  header("Location: users.php");
  exit();
}

$editData = null;
if(isset($_GET['edit'])){
  $id = intval($_GET['edit']);
  $res = mysqli_query($conn,"SELECT * FROM users WHERE id=$id");
  $editData = mysqli_fetch_assoc($res);
}

if(isset($_POST['save'])){
  $username = $_POST['username'];
  $password = $_POST['password'];
  $class    = $_POST['class'];
  $school   = $_POST['school'];

  if(!empty($_POST['id'])){
    $id = intval($_POST['id']);

    if(!empty($password)){
      $password = md5($password);
      mysqli_query($conn,"
        UPDATE users 
        SET username='$username', password='$password',
            class='$class', school='$school'
        WHERE id=$id
      ");
    } else {
      mysqli_query($conn,"
        UPDATE users 
        SET username='$username',
            class='$class', school='$school'
        WHERE id=$id
      ");
    }

  } else {
    $password = md5($password);

    mysqli_query($conn,"
      INSERT INTO users (username,password,class,school,role)
      VALUES('$username','$password','$class','$school','student')
    ");
  }

  header("Location: users.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý học sinh</title>
  <link rel="stylesheet" href="../assets/css/navbar.css">
  <link rel="stylesheet" href="../assets/css/users.css">
</head>
<body>

<h2>QUẢN LÝ HỌC SINH</h2>

<div class="form-box">
<h3><?php echo $editData ? "Sửa học sinh" : "Thêm học sinh"; ?></h3>

<form method="post">
  <input type="hidden" name="id" value="<?php echo $editData['id'] ?? '' ?>">

  <input name="username" placeholder="Tên đăng nhập" required
    value="<?php echo $editData['username'] ?? '' ?>"><br>

  <input type="password" name="password" placeholder="Mật khẩu (để trống nếu không đổi)"><br>

  <input name="class" placeholder="Lớp"
    value="<?php echo $editData['class'] ?? '' ?>"><br>

  <input name="school" placeholder="Trường"
    value="<?php echo $editData['school'] ?? '' ?>"><br>

  <button name="save">Lưu</button>
</form>
</div>

<h3>Danh sách học sinh</h3>

<table>
<tr>
  <th>ID</th>
  <th>Tên</th>
  <th>Lớp</th>
  <th>Trường</th>
  <th>Chỉnh sửa</th>
</tr>

<?php
$q = mysqli_query($conn,"
  SELECT * FROM users 
  WHERE role='student'
  ORDER BY id DESC
");

while($r = mysqli_fetch_assoc($q)){
  echo "<tr>
    <td>{$r['id']}</td>
    <td>{$r['username']}</td>
    <td>{$r['class']}</td>
    <td>{$r['school']}</td>
    <td>
      <a class='edit' href='?edit={$r['id']}'>Sửa</a>
      <a class='delete' href='?delete={$r['id']}' onclick=\"return confirm('Xóa học sinh này?')\">Xóa</a>
    </td>
  </tr>";
}
?>
</table>

</body>
</html>