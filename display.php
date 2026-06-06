<?php
// define variables and set to empty values
$name = $email = $gender = $comment = $website = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = test($_POST["name"] ?? "");
    $email = test($_POST["email"] ?? "");
    $website = test($_POST["website"] ?? "");
    $comment = test($_POST["comment"] ?? "");
    $gender = test($_POST["gender"] ?? "");
}

function test($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<!DOCTYPE HTML>
<html>
<body>
    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <h2>Your Input:</h2>
        <p>Name: <?php echo $name; ?></p>
        <p>Email: <?php echo $email; ?></p>
        <p>Website: <?php echo $website; ?></p>
        <p>Comment: <?php echo $comment; ?></p>
        <p>Gender: <?php echo $gender; ?></p>
    <?php else: ?>
        <p>No data submitted. Please submit the form from <a href="index.php">index.php</a>.</p>
    <?php endif; ?>
</body>
</html>
