<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Docker Compose Training</title>
</head>
<body>

<h1>Docker Compose Training</h1>

<h2>MySQL</h2>

<?php
$conn = mysqli_connect('db', 'user', 'test', 'myDb');

$result = mysqli_query($conn, "SELECT * FROM Person");

echo '<table border="1" cellpadding="8">';
echo '<tr><th>ID</th><th>Name</th></tr>';

while ($row = mysqli_fetch_assoc($result)) {
    echo '<tr>';
    foreach ($row as $value) {
        echo '<td>' . htmlspecialchars((string)$value) . '</td>';
    }
    echo '</tr>';
}

echo '</table>';
mysqli_close($conn);
?>

<h2>PostgreSQL</h2>

<?php
$conn = pg_connect("host=postgresql port=5432 dbname=myDb user=user password=test");

$result = pg_query($conn, "SELECT * FROM person");

echo '<table border="1" cellpadding="8">';
echo '<tr><th>ID</th><th>Name</th></tr>';

while ($row = pg_fetch_assoc($result)) {
    echo '<tr>';
    foreach ($row as $value) {
        echo '<td>' . htmlspecialchars((string)$value) . '</td>';
    }
    echo '</tr>';
}

echo '</table>';
pg_close($conn);
?>

</body>
</html>
