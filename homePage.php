<?php
session_start();
$pfp = null;
$username = null;

// Redirect to login if not logged in and trying to access contacts
if (
    isset($_GET['goto']) && $_GET['goto'] === 'contacts'
    && !isset($_SESSION['user_id'])
) {
    header("Location: http://localhost/katalogos/login.php");
    exit;
}

// Fetch user profile picture if logged in
if (isset($_SESSION['user_id'])) {
    $conn = new mysqli("localhost", "root", "", "katalogos");
    if ($conn->connect_error) {
        $pfp = null;
    } else {
        $stmt = $conn->prepare("SELECT username, pfp FROM users WHERE id=?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $stmt->bind_result($username, $pfp);
        $stmt->fetch();
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact List Home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: lightblue;
        }
        .home-container {
            background: grey;
            width: 60%;
            margin: 80px auto;
            border: 2px solid black;
            border-radius: 10px;
            padding: 40px 20px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            position: relative;
        }
        .user-pfp-area {
            position: absolute;
            top: 20px;
            right: 30px;
            display: flex;
            align-items: center;
            z-index: 10;
        }
        .user-pfp-area img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 2px solid #222;
            object-fit: cover;
            background: #fff;
        }
        .user-pfp-area span {
            color: #222;
            font-weight: bold;
            margin-right: 10px;
            font-size: 17px;
        }
        h1 {
            color: black;
            margin-bottom: 30px;
        }
        p {
            color: #222;
            font-size: 18px;
            margin-bottom: 40px;
        }
        #goto-list {
            background: black;
            color: grey;
            border: none;
            padding: 15px 40px;
            font-size: 20px;
            border-radius: 5px;
            transition: background 0.2s, color 0.2s;
        }
        #goto-list:hover {
            background: #222;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="home-container">
        <!-- User profile picture area (top right) -->
        <?php if ($username): ?>
        <div class="user-pfp-area">
            <span><?php echo htmlspecialchars($username); ?></span>
            <img src="<?php echo $pfp ? 'uploads/' . htmlspecialchars($pfp) : 'avatar.png'; ?>" alt="Profile Picture">
            <form action="logout.php" method="post" style="margin-left:15px;">
                <button type="submit" class="btn btn-sm btn-danger" style="margin-left:10px;">Log Out</button>
            </form>
        </div>
        <?php endif; ?>

        <!-- Sign Up / Log In options -->
        <div style="display: flex; justify-content: center; margin-bottom: 20px;">
            <a href="http://localhost/katalogos/signup.php" class="btn btn-outline-dark btn-sm" style="margin-right:10px;">Sign Up</a>
            <a href="http://localhost/katalogos/login.php" class="btn btn-dark btn-sm">Log In</a>
        </div>
        <h1>Welcome to Your Contact List</h1>
        <p>
            Manage your contacts easily and efficiently.<br>
            Click the button below to view and edit your contact list.
        </p>
        <hr style="border-top: 1px solid #222; width: 80%; margin: 30px auto;">
        <h2>About Haleon</h2>
        <p>
            <strong>Haleon</strong> is a fictional company dedicated to helping you organize your personal and professional connections.<br>
            Our contact list solution is designed to be simple, secure, and accessible from anywhere.<br>
            With Haleon, you can:
        </p>
        <ul style="text-align:left; display:inline-block; margin-bottom:30px; color:#222; font-size:17px;">
            <li>Store unlimited contacts with detailed information</li>
            <li>Quickly search and edit your contact list</li>
            <li>Keep your data safe and private</li>
            <li>Access your contacts from any device</li>
        </ul>
        <p>
            Join thousands of users who trust Haleon to keep their connections organized!
        </p>
        <hr style="border-top: 1px solid #222; width: 80%; margin: 30px auto;">
        <button id="goto-list">Go to List</button>
    </div>
    <script>
        document.getElementById('goto-list').onclick = function() {
            <?php if (isset($_SESSION['user_id'])): ?>
                window.location.href = 'http://localhost/katalogos/index.php';
            <?php else: ?>
                alert('You need to log in first to view your contacts.');
            <?php endif; ?>
        };
    </script>
</body>
</html>