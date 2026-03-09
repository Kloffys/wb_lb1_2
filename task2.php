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

$project = $_POST['project'];

echo "<h2>Загальний час роботи над проектом</h2>";

$sql = "SELECT project.name,
        SUM(TIMESTAMPDIFF(HOUR, time_start, time_end)) AS total_hours
        FROM work
        JOIN project ON work.FID_PROJECTS = project.ID_PROJECTS
        WHERE project.ID_PROJECTS = :project";

$stmt = $dbh->prepare($sql);

$stmt->execute([
    ':project' => $project
]);

$row = $stmt->fetch(PDO::FETCH_ASSOC);

echo "Проект: ".$row['name']."<br>";
echo "Загальний час: ".$row['total_hours']." годин<br>";

echo "<br><a href='index.php'>Назад</a>";

?>