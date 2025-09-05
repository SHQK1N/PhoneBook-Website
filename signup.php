<?php
session_start();
$conn = new mysqli("localhost", "root", "", "katalogos");
if ($conn->connect_error) {
    die("Database connection failed.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize input
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $pfp = null;

    // Handle profile picture upload
    if (isset($_FILES['pfp']) && $_FILES['pfp']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['pfp']['name'], PATHINFO_EXTENSION);
        $pfp = 'pfp_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        move_uploaded_file($_FILES['pfp']['tmp_name'], __DIR__ . '/uploads/' . $pfp);
    }

    if (!$username || !$email || !$password) {
        echo "All fields are required.";
        exit;
    }

    // Check if user/email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo "Username or email already exists.";
        $stmt->close();
        $conn->close();
        exit;
    }
    $stmt->close();

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, pfp) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $hashed, $pfp);
    if ($stmt->execute()) {
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['username'] = $username;
        echo "success";
    } else {
        echo "Error: Could not create account.";
    }
    $stmt->close();
    $conn->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - Haleon Contact List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: lightblue;
        }
        .signup-container {
            background: grey;
            width: 400px;
            margin: 80px auto;
            border: 2px solid black;
            border-radius: 10px;
            padding: 40px 30px 30px 30px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }
        h2 {
            color: black;
            margin-bottom: 30px;
            text-align: center;
        }
        .form-group label {
            color: #222;
        }
        .btn-primary {
            background: black;
            color: grey;
            border: none;
        }
        .btn-primary:hover {
            background: #222;
            color: #fff;
        }
        .alert {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Sign Up</h2>
        <form id="signupForm" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required maxlength="50">
            </div>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" class="form-control" id="email" name="email" required maxlength="100">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required minlength="6">
            </div>
            <div class="form-group">
                <label for="pfp">Profile Picture</label>
                <input type="file" class="form-control-file" id="pfp" name="pfp" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
            <div id="signupMsg"></div>
        </form>
        <div style="text-align:center; margin-top:15px;">
            <a href="http://localhost/katalogos/login.php">Already have an account? Log In</a>
            <br>
            <a href="http://localhost/katalogos/homePage.php" style="display:inline-block; margin-top:10px;">&#8592; Back to Homepage</a>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $('#signupForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: 'signup.php',
                type: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#signupMsg').html(response);
                    if(response.includes('success')) {
                        $('#signupForm')[0].reset();
                    }
                }
            });
        });
    </script>
</body>
</html>
