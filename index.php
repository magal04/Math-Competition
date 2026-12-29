
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start();

require_once __DIR__ . "/config/db.php";
// require_once: Loads a PHP file. It also prevents the same file from being loaded more than once.
// DIR: Gets the current folder location of the PHP file.
// /config/db.php: Tells PHP to look inside the config folder for db.php.

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, fullname, password
         FROM users
         WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["fullname"] = $user["fullname"];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Incorrect email or password.";
        }

    } else {
        $message = "Incorrect email or password.";
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Math Competition Login</title>
    <link rel="stylesheet" href="style.css">
</head>



<body>
<div class="container">

    <h1>Welcome Back!</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <input type="email"
               name="email"
               placeholder="Email Address"
               required>

        <br><br>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <br><br>

        <button type="submit" >Login</button>

    </form>

    <p>Don't have an account?
        <a href="register.php" class="signup-button">Sign Up</a>
    </p>
</div>

</body>
</html> 