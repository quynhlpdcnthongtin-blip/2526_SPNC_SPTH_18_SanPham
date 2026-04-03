<?php 
session_start(); 
include("../config/db.php");
include("../includes/navbar.php");

if(isset($_GET['delete'])){
  $id = intval($_GET['delete']);
  mysqli_query($conn,"DELETE FROM questions WHERE id=$id");
  header("Location: questions.php");
  exit();
}

$editData = null;
if(isset($_GET['edit'])){
  $id = intval($_GET['edit']);
  $res = mysqli_query($conn,"SELECT * FROM questions WHERE id=$id");
  $editData = mysqli_fetch_assoc($res);
}

if(isset($_POST['save'])){
  $q = $_POST['q'];
  $a = $_POST['a'];
  $b = $_POST['b'];
  $c = $_POST['c'];
  $d = $_POST['d'];
  $correct = strtoupper(substr($_POST['correct'],0,1));

  if(!empty($_POST['id'])){ // UPDATE
    $id = intval($_POST['id']);
    mysqli_query($conn,"
      UPDATE questions 
      SET question='$q', a='$a', b='$b', c='$c', d='$d', correct='$correct'
      WHERE id=$id
    ");
  } else { // INSERT
    mysqli_query($conn,"
      INSERT INTO questions (question,a,b,c,d,correct) 
      VALUES('$q','$a','$b','$c','$d','$correct')
    ");
  }

  header("Location: questions.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý câu hỏi</title>
  <link rel="stylesheet" href="../assets/css/questions.css">
</head>
<body>

<h2>QUẢN LÝ CÂU HỎI</h2>

<div class="form-box">
<h3><?php echo $editData ? "Sửa câu hỏi" : "Thêm câu hỏi"; ?></h3>

<form method="post">
  <input type="hidden" name="id" value="<?php echo $editData['id'] ?? '' ?>">

  <input name="q" placeholder="Câu hỏi" required
    value="<?php echo $editData['question'] ?? '' ?>"><br>

  <input name="a" placeholder="Phương án A" required
    value="<?php echo $editData['a'] ?? '' ?>"><br>

  <input name="b" placeholder="Phương án B" required
    value="<?php echo $editData['b'] ?? '' ?>"><br>

  <input name="c" placeholder="Phương án C" required
    value="<?php echo $editData['c'] ?? '' ?>"><br>

  <input name="d" placeholder="Phương án D" required
    value="<?php echo $editData['d'] ?? '' ?>"><br>

  <label>Đáp án đúng:</label>
  <select name="correct">
    <?php
      $cur = $editData['correct'] ?? 'A';
      foreach(['A','B','C','D'] as $opt){
        $sel = ($cur == $opt) ? "selected" : "";
        echo "<option $sel>$opt</option>";
      }
    ?>
  </select><br><br>

  <button name="save">Lưu</button>
</form>
</div>

<h3>Danh sách câu hỏi</h3>

<table>
<tr>
  <th>ID</th>
  <th>Câu hỏi</th>
  <th>A</th>
  <th>B</th>
  <th>C</th>
  <th>D</th>
  <th>Đáp án đúng</th>
  <th>Chỉnh sửa</th>
</tr>
  
<?php
$q = mysqli_query($conn,"SELECT * FROM questions ORDER BY id DESC");

while($r = mysqli_fetch_assoc($q)){
  echo "<tr>
    <td>{$r['id']}</td>
    <td>{$r['question']}</td>
    <td>{$r['a']}</td>
    <td>{$r['b']}</td>
    <td>{$r['c']}</td>
    <td>{$r['d']}</td>
    <td><b>{$r['correct']}</b></td>
    <td>
      <a class='edit' href='?edit={$r['id']}'>Sửa</a>
      <a class='delete' href='?delete={$r['id']}' onclick=\"return confirm('Xóa câu hỏi này?')\">Xóa</a>
    </td>
  </tr>";
}
?>
</table>

</body>
</html>