<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    Welcome, <?php echo $_SESSION['user']; ?> |
    <a href="logout.php">Logout</a>
</div>

<div class="skills">
    <h2>Available Skills</h2>

<?php
$result = $conn->query("SELECT * FROM skills");

while ($row = $result->fetch_assoc()) {
    echo "
    <div class='skill-card'>
        <h3>{$row['skill_name']}</h3>
        <p>{$row['description']}</p>
    </div>";
}
?>

</div>

</body>
</html>
