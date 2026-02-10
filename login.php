<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "db");

$fname = "";
$password = "";
$err = "";

if (isset($_POST['login'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    if (empty($fname)) {
        $err = "Username is required!";
    } else if (empty($password)) {
        $err = "Password is required!";
    } else {
        // EMERGENCY: Use MD5 for now
        $hashed_password = md5($password);
        $sql = "SELECT * FROM users WHERE firstname = '".$fname."' AND password = '".$hashed_password."' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) == 1) {
            header('location: home.php');
            exit();
        } else {
            $err = "Your username or password is incorrect!";
        }
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login System</title>
    <link rel="stylesheet" href="css/login_style.css">
</head>
<body>
    <div class="box">
        <h1>Login Here</h1>
        <div class="err">
            <?php echo $err; ?>
        </div>
        <form action="login.php" method="post">
            <input type="text" name="fname" placeholder="Enter username" value="<?php echo htmlspecialchars($fname); ?>">
            <input type="password" name="password" placeholder="Enter password">
            <input type="submit" value="Login" name="login">
            Not yet a member? <a href="signup.php" style="color: #ffc107;">Sign up</a>
        </form>
    </div>
</body>
</html>