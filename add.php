<?php
require_once 'conn.php';

$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$photo = '';

if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $filename = uniqid() . '_' . basename($_FILES["photo"]["name"]);
    $targetFile = $targetDir . $filename;
    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
        $photo = $targetFile;
    }
}

$q = "INSERT INTO contacts (firstname, lastname, email, phone, photo) VALUES ('$firstname', '$lastname', '$email', '$phone', '$photo')";
$result = $mysqli->query($q);

$data['error'] = $result ? '0' : $mysqli->error;
print json_encode($data);
?>