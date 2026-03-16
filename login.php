<?php
session_start();
include "cfg/dbconnect.php";

$email = "";
$password = "";
$err_msg = "";
$remember = "";

if (isset($_POST["submit"])) {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (isset($_POST["remember"])) {
        $remember = $_POST["remember"];
    }

    if ($email == "" || $password == "") {
        $err_msg = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err_msg = "Please enter a valid email address.";
    } else {
        $password = md5($password);

        // Basic security improvement: prepared statement
        $sql = "SELECT * FROM users WHERE email = ? AND password = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $email, $password);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $_SESSION["name"] = $row["name"];
                $_SESSION["email"] = $row["email"];

                if (isset($_POST["remember"])) {
                    setcookie(
                        "remember_email",
                        $email,
                        time() + 3600 * 24 * 365,
                        "/",
                    );
                    setcookie("remember", "1", time() + 3600 * 24 * 365, "/");
                } else {
                    setcookie("remember_email", "", time() - 3600, "/");
                    setcookie("remember", "", time() - 3600, "/");
                }

                header("Location: index.php");
                exit();
            } else {
                $err_msg = "Incorrect Email Id/Password";
            }

            mysqli_stmt_close($stmt);
        } else {
            $err_msg = "Something went wrong. Please try again.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<?php include "header.php"; ?>

<form class="form-1" action="login.php" method="post">
    <h2>Login Form</h2>

    <?php if ($err_msg != "") { ?>
        <p class="err-msg"><?php echo $err_msg; ?></p>
    <?php } ?>

    <div class="col-md-12 form-group">
        <label>Email Id</label>
        <input
            type="text"
            class="form-control"
            name="email"
            id="email"
            value="<?php if (!empty($email)) {
                echo htmlspecialchars($email);
            } elseif (isset($_COOKIE["remember_email"])) {
                echo htmlspecialchars($_COOKIE["remember_email"]);
            } ?>"
            placeholder="Enter your Email Id"
            required
        >
    </div>

    <div class="col-md-12 form-group">
        <label>Password</label>
        <input
            type="password"
            class="form-control"
            name="password"
            id="password"
            placeholder="Enter Password"
            required
        >
    </div>

    <div class="col-md-12 form-group">
        <input
            type="checkbox"
            name="remember"
            class="check"
            <?php if (!empty($remember) || isset($_COOKIE["remember"])) {
                echo "checked";
            } ?>
        >
        Remember Me
    </div>

    <div class="col-md-12 form-group text-right">
        <button type="submit" style="font-family: Arial, sans-serif;" class="btn btn-primary" name="submit">LOG</button>&nbsp;&nbsp;
        <a href="index.php" class="btn btn-danger" name="cancel" style="font-family: Arial, sans-serif;">Cancel</a>
    </div>
</form>
</body>
</html>
