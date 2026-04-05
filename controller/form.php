<?php
require_once __DIR__ . "/../db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../form.php");
    exit;
}

$name = trim($_POST["Name"] ?? "");
$age = (int)($_POST["Age"] ?? 0);
$email = trim($_POST["Email"] ?? "");

if ($name === "" || $age <= 0 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../form.php");
    exit;
}

$stmt = $conn->prepare("INSERT INTO users (name, age, email) VALUES (?, ?, ?)");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("sis", $name, $age, $email);
if (!$stmt->execute()) {
    die("Insert failed: " . $stmt->error);
}

$stmt->close();
$conn->close();

header("Location: ../submit.php");
exit;
?>
