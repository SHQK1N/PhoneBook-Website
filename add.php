<?php
require_once 'conn.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo "Not logged in.";
    exit;
}

$conn = new mysqli("localhost", "root", "", "katalogos");
if ($conn->connect_error) {
    die("Database connection failed.");
}

// Get and sanitize input
$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$photo = null;

// Handle photo upload if needed
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $photo = 'contact_' . time() . '_' . rand(1000,9999) . '.' . $ext;
    move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/uploads/' . $photo);
}

$stmt = $conn->prepare("INSERT INTO contacts (firstname, lastname, phone, email, photo, user_id) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssi", $firstname, $lastname, $phone, $email, $photo, $user_id);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "Error: Could not add contact.";
}
$stmt->close();
$conn->close();
?>

<script>
$('#myModal form').on('submit', function(e){
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
        url: 'add.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response){
            $('#myModal').modal('hide');
            // Refresh the contact list
            // If you have a function like loadData(), call it here:
            loadData();
        }
    });
});
</script>