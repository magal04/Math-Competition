<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);


// include "db.php";


require_once __DIR__ . "/config/db.php";
// require_once: Loads a PHP file. It also prevents the same file from being loaded more than once.
// DIR: Gets the current folder location of the PHP file.
// /config/db.php: Tells PHP to look inside the config folder for db.php.

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);


    if ($fullname == "" || $email == "" || $password == "") {
        $message = "Please fill in the fields.";
    

} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = "Please enter a valid email.";

} elseif (strlen($password) < 8) {
    $message = "Password must be at least 8 characters";

} else {
    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $stmt = $conn->prepare(
        "INSERT INTO users (fullname, email, password)
        VALUES (?, ?, ?)"
    );

    $stmt->bind_param(
        "sss",
        $fullname,
        $email,
        $hashedPassword
    );

    // if ($stmt->execute()) {
    //     header("Location: index.php");
    //     exit();

    // } else {
    //     $message = "Email may already be registered.";
    // }

    // $stmt->close();

#----------------------------------
    try {

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        }
    
    } catch (mysqli_sql_exception $e) {
    
        if ($e->getCode() == 1062) {
            $message = "This email may already be registered.";
        } else {
            $message = "Something went wrong. Please try again.";
        }
    
    }
    
    $stmt->close();
}

}
?>




<!DOCTYPE html>
<html>
<head>
    <title>Math Competition - Create Account</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
<div class="container">

    <h1>Create Your Account</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <!-- <form method="POST"> -->
    <form method="POST" action="register.php">



        <!-- <label>Full Name</label> -->
        <input type="text" 
                name="fullname"
                placeholder= "Full Name" 
                required>

        <br><br>

        <!-- <label>Email Address</label> -->
        <input type="email" 
                name="email"
                placeholder= "Email Address"
                required>


        <br><br>

        <!-- <label>Password</label> -->
        <input type="password"
                name="password"
                placeholder= "Password" 
                required>

        <br><br>


        <button type="submit">Sign Up </button>

</form>


<p>Already have an account?
    <a href="index.php" class="login-button">Login</a>
</p>
</div>
</body>
</html>
