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

$department = $_POST['department'];

echo "<h2>Кількість співробітників у відділі</h2>";

$sql = "SELECT department.chief,
        COUNT(worker.ID_WORKER) AS workers_count
        FROM worker
        JOIN department ON worker.FID_DEPARTMENT = department.ID_DEPARTMENT
        WHERE department.ID_DEPARTMENT = :department";

$stmt = $dbh->prepare($sql);

$stmt->execute([
    ':department' => $department
]);

$row = $stmt->fetch(PDO::FETCH_ASSOC);

echo "Керівник: ".$row['chief']."<br>";
echo "Кількість співробітників: ".$row['workers_count']."<br>";

echo "<br><a href='index.php'>Назад</a>";

?>