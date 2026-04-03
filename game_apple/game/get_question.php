<?php
session_start();
include("../config/db.php");

header('Content-Type: application/json');

$q = mysqli_query($conn,"
  SELECT question, a, b, c, d, correct 
  FROM questions 
  ORDER BY RAND() 
  LIMIT 1
");

$data = mysqli_fetch_assoc($q);

if(!$data){
  echo json_encode([
    "error" => "no_data"
  ]);
} else {
  echo json_encode($data);
}
?>