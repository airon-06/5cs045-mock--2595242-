<?php
require __DIR__ . "/connect.php";

$exam_books = $pdo->prepare("SELECT * FROM exam_books");
$exam_books->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link res=stylesheet href="styles.css">
</head>
<body>
	<h1>Book List</h1>
    <form>
  <label for="title">Title:</label><br>
  <input type="text" id="title" name="title"><br>
  <label for="pages">Pages:</label><br>
  <input type="text" id="pages" name="pages">
	</form>
	<button type = "Submit">Submit</button>
        <?php foreach ($exam_books as $key) { ?>
        	<div class = "card>

            
        <?php } ?>

    </table>
    <a href="add.php">Add</a>
</body>
</html>