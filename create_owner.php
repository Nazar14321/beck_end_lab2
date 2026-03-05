<?php
require_once "db.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim((string)($_POST["Name"] ?? ""));
    $surname = trim((string)($_POST["Surname"] ?? ""));

    if ($name === "" || $surname === "") {
        $msg = "Помилка: поля Name та Surname не можуть бути порожні.";
    } else {
        $name_esc = mysqli_real_escape_string($link, $name);
        $surname_esc = mysqli_real_escape_string($link, $surname);
        $q = "INSERT INTO owners (Name, Surname) VALUES ('$name_esc', '$surname_esc')";
        if (mysqli_query($link, $q)) {
            $new_id = mysqli_insert_id($link);
            $msg = "OK. Додано власника з Owner_ID=" . h($new_id);
        } else {
            $msg = "SQL error: " . h(mysqli_error($link));
        }
    }
}
?>
<!doctype html>
<html lang="uk">
<head><meta charset="utf-8"><title>Додати власника</title></head>
<body style="font-family:Arial;">
  <h3>Додати нового власника</h3>
  <?php if ($msg !== "") { echo "<p style='color:blue'>" . h($msg) . "</p>"; } ?>

  <form method="post" action="">
    <label>Name:</label><br>
    <input type="text" name="Name" size="30" value=""><br><br>

    <label>Surname:</label><br>
    <input type="text" name="Surname" size="30" value=""><br><br>

    <input type="submit" value="Додати">
  </form>

  <p><a href="owner.php">Повернутися до таблиці owners</a> | <a href="index.php">На головну</a></p>
</body>
</html>
