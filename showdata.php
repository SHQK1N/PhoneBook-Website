<?php
session_start();
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo json_encode([]);
    exit;
}
$conn = new mysqli("localhost", "root", "", "katalogos");
$result = $conn->query("SELECT * FROM contacts WHERE user_id = $user_id");
$contacts = [];
while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}
echo json_encode($contacts);
?>