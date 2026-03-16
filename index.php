<?php
session_start();

if (!isset($_SESSION["name"]) || !isset($_SESSION["email"])) {
    header("location:login.php");
    exit();
}

$name = $_SESSION["name"];
$email = $_SESSION["email"];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .dashboard-wrap {
            max-width: 720px;
            margin: 50px auto;
            background: #fff;
            border: 1px solid #e6e6e6;
            border-radius: 10px;
            padding: 30px;
        }
        .dashboard-wrap h2 {
            margin-top: 0;
            color: #222;
        }
        .dashboard-wrap p {
            margin: 10px 0;
            color: #555;
        }
        .logout-btn {
            display: inline-block;
            margin-top: 18px;
            background: #d9534f;
            color: #fff;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 6px;
        }
        .logout-btn:hover {
            background: #c9302c;
        }
    </style>
</head>
<body>
<?php include "header.php"; ?>

<div class="dashboard-wrap">
    <h2>Welcome, <?php echo htmlspecialchars($name); ?>!</h2>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    <p>You are logged in successfully.</p>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>
