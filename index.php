<?php require_once "db.php"; ?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8">
  <title>Lab2: Cars & Owners</title>
</head>
<body style="font-family:Arial;">
  <h2>Лабораторна №2: введення / редагування / видалення / сортування</h2>

  <h3>Перегляд таблиць</h3>
  <ul>
    <li><a href="cars.php">Cars (машини)</a></li>
    <li><a href="owner.php">Owners (власники)</a></li>
  </ul>

  <h3>Додавання</h3>
  <ul>
    <li><a href="create_car.php">Додати машину</a></li>
    <li><a href="create_owner.php">Додати власника</a></li>
  </ul>

  <h3>Редагування</h3>
  <ul>
    <li>Редагування робиться з таблиць: <a href="cars.php">Cars</a> / <a href="owner.php">Owners</a> (кнопка Edit)</li>
  </ul>

  <h3>Видалення</h3>
  <ul>
    <li><a href="delete_car.php">Видалити машини (через чекбокси)</a></li>
    <li><a href="delete_owner.php">Видалити власників (через чекбокси)</a></li>
  </ul>

  <h3>Сортування</h3>
  <ul>
    <li><a href="sort_cars.php">Сортування машин</a></li>
    <li><a href="sort_owners.php">Сортування власників</a></li>
  </ul>
</body>
</html>
