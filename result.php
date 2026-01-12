<?php
include "db.php";
$score = 0;

if(isset($_POST['ans'])) {
  foreach($_POST['ans'] as $qid => $ans) {
    $q = mysqli_query($conn,"SELECT correct_option FROM questions WHERE id=$qid");
    $row = mysqli_fetch_assoc($q);
    if($row['correct_option'] == $ans) {
      $score++;
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Result</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="quiz-box">
<h2>Your Score</h2>
<p><?= $score ?> / 30</p>
</div>

</body>
</html>
