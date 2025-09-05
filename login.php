<?php
session_start();
$conn = new mysqli("localhost", "root", "", "katalogos");
if ($conn->connect_error) {
    die("Database connection failed.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        echo "All fields are required.";
        exit;
    }

    // Allow login with username or email
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $db_username, $db_password);
        $stmt->fetch();
        if (password_verify($password, $db_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $db_username;
            echo "success";
        } else {
            echo "Invalid username/email or password.";
        }
    } else {
        echo "Invalid username/email or password.";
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
    <title>Log In - Haleon Contact List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: lightblue;
        }
        .login-container {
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
    <div class="login-container">
        <h2>Log In</h2>
        <form id="loginForm" method="post">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" class="form-control" id="username" name="username" required maxlength="100">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Log In</button>
            <div id="loginMsg"></div>
        </form>
        <div style="text-align:center; margin-top:15px;">
            <a href="signup.php">Don't have an account? Sign Up</a>
            <br>
            <a href="http://localhost/katalogos/homePage.php" style="display:inline-block; margin-top:10px;">&#8592; Back to Homepage</a>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $('#loginForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: 'login.php',
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if(response.trim() === "success") {
                        $('#loginMsg').html('<div class="alert alert-success">Login successful! Redirecting...</div>');
                        setTimeout(function() {
                            window.location.href = "http://localhost/katalogos/homePage.php";
                        }, 1200);
                    } else {
                        $('#loginMsg').html('<div class="alert alert-danger">' + response + '</div>');
                    }
                }
            });
        });
    </script>
</body>
</html>