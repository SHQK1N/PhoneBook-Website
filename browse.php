<?php
require_once 'conn.php';
header('Content-Type: application/json');

$where = [];
$params = [];
$types = "";

if (!empty($_GET['name'])) {
    $where[] = "(firstname LIKE ? OR lastname LIKE ?)";
    $name = '%' . $_GET['name'] . '%';
    $params[] = $name;
    $params[] = $name;
    $types .= "ss";
}
if (!empty($_GET['phone'])) {
    $where[] = "phone LIKE ?";
    $params[] = '%' . $_GET['phone'] . '%';
    $types .= "s";
}

$sql = "SELECT * FROM contacts";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
?>