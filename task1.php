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
$date = $_POST['date'];

echo "<h2>Завдання по проекту</h2>";

$sql = "SELECT worker.ID_WORKER, project.name, work.description
        FROM work
        JOIN worker ON work.FID_WORKER = worker.ID_WORKER
        JOIN project ON work.FID_PROJECTS = project.ID_PROJECTS
        WHERE work.FID_PROJECTS = :project AND work.date = :date";

$stmt = $dbh->prepare($sql);

$stmt->execute([
    ':project' => $project,
    ':date' => $date
]);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    echo "Працівник ID: ".$row['ID_WORKER']."<br>";
    echo "Проект: ".$row['name']."<br>";
    echo "Завдання: ".$row['description']."<br>";
    echo "<hr>";
}

echo "<a href='index.php'>Назад</a>";

?>