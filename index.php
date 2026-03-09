<?php

$dsn = "mysql:host=MySql-8.0;dbname=lb_pdo_workers";
$user = 'root';
$pass = '';

try {
    $dbh = new PDO($dsn, $user, $pass);
}
catch (PDOException $e) {
    echo "Error!: " . $e->getMessage();
    die();
}

echo "<h1>Система обліку роботи співробітників</h1>";

echo "<hr>";

echo "<h2>1. Завдання по проекту на вибрану дату</h2>";

echo "<form action='task1.php' method='post'>";

echo "Проект: <select name='project'>";

$stmt = $dbh->query("SELECT * FROM project");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<option value='".$row['ID_PROJECTS']."'>".$row['name']."</option>";
}

echo "</select><br><br>";

echo "Дата: <input type='date' name='date'><br><br>";

echo "<input type='submit' value='Показати'>";

echo "</form>";

echo "<hr>";

echo "<h2>2. Загальний час роботи над проектом</h2>";

echo "<form action='task2.php' method='post'>";

echo "Проект: <select name='project'>";

$stmt = $dbh->query("SELECT * FROM project");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<option value='".$row['ID_PROJECTS']."'>".$row['name']."</option>";
}

echo "</select><br><br>";

echo "<input type='submit' value='Порахувати'>";

echo "</form>";

echo "<hr>";

echo "<h2>3. Кількість співробітників у відділі</h2>";

echo "<form action='task3.php' method='post'>";

echo "Керівник: <select name='department'>";

$stmt = $dbh->query("SELECT * FROM department");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<option value='".$row['ID_DEPARTMENT']."'>".$row['chief']."</option>";
}

echo "</select><br><br>";

echo "<input type='submit' value='Показати'>";

echo "</form>";

?>