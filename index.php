<?php
include "db.php";
$query = "SELECT * FROM questions ORDER BY RAND() LIMIT 30";
$result = mysqli_query($conn, $query);
$questions = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Indian History Quize</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="quiz-box">
<h2>Indian History Quize</h2>

<form method="post" action="result.php" id="quizForm">

<?php foreach($questions as $index => $q): ?>
<div class="question-box" id="q<?= $index ?>">
  <p><?= ($index+1).". ".$q['question']; ?></p>

  <?php for($i=1;$i<=4;$i++): ?>
  <label>
    <input type="radio" name="ans[<?= $q['id'] ?>]" value="<?= $i ?>">
    <?= $q["option$i"]; ?>
  </label><br>
  <?php endfor; ?>
</div>
<?php endforeach; ?>

<button type="submit">Submit Quize</button>
</form>

<div id="timer">20</div>
</div>

<script src="script.js"></script>
</body>
</html>
