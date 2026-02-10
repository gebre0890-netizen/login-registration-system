<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "db");

$fname = $lname = $email = $sex = $pass1 = $pass2 = "";
$err = array();
$congra = "";

if (isset($_POST['Signup'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $sex = mysqli_real_escape_string($conn, $_POST['sex']);
    $pass1 = mysqli_real_escape_string($conn, $_POST['pass1']);
    $pass2 = mysqli_real_escape_string($conn, $_POST['pass2']);
    
    if (empty($fname)) array_push($err, "First name is required!");
    if (empty($email)) array_push($err, "Email is required!");
    if (empty($pass1)) array_push($err, "Password is required!");
    if ($pass1 != $pass2) array_push($err, "Password mismatch!");
    
    // Strong password validation
    if (!empty($pass1)) {
        if (strlen($pass1) < 8) array_push($err, "Password must be at least 8 characters!");
        if (!preg_match('/[A-Z]/', $pass1)) array_push($err, "Password must contain at least one uppercase letter!");
        if (!preg_match('/[a-z]/', $pass1)) array_push($err, "Password must contain at least one lowercase letter!");
        if (!preg_match('/[0-9]/', $pass1)) array_push($err, "Password must contain at least one number!");
        if (!preg_match('/[\W_]/', $pass1)) array_push($err, "Password must contain at least one special character!");
    }
    
    // Check if user exists
    $user_check_query = "SELECT * FROM users WHERE firstname = '$fname' OR email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $user_check_query);
    
    if ($result) {
        $user = mysqli_fetch_assoc($result);
        if ($user) {
            if ($user['firstname'] === $fname) array_push($err, "Username already exists!");
            if ($user['email'] === $email) array_push($err, "Email is already registered!");
        }
    }
    
    // Register if no errors
    if (count($err) == 0) {
      $hashed_password = md5($pass1); // Temporary fix for deadline
        
        $query = "INSERT INTO users (firstname, lastname, sex, email, password) 
                  VALUES ('$fname', '$lname', '$sex', '$email', '$hashed_password')";
        
        if (mysqli_query($conn, $query)) {
            $congra = "You are successfully registered! You can log in now!";
            $fname = $lname = $email = $sex = $pass1 = $pass2 = "";
        } else {
            array_push($err, "Registration failed: " . mysqli_error($conn));
        }
    }
}
?>
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup System</title>
    <link rel="stylesheet" href="css/signup_style.css">
    <style>
        .password-info {
            color: #ffc107;
            font-size: 12px;
            margin: 10px 0;
            padding: 8px;
            background: rgba(0,0,0,0.3);
            border-radius: 5px;
        }
        .success-msg {
            color: #4CAF50;
            background: rgba(76, 175, 80, 0.1);
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="box2">
        <h1>Signup Here</h1>
        
        <!-- Password requirements -->
        <div class="password-info">
            <!-- <strong>Password Requirements:</strong><br>
            • Minimum 8 characters<br>
            • At least one uppercase letter<br>
            • At least one lowercase letter<br>
            • At least one number<br>
            • At least one special character -->
        </div>
        
        <!-- Include error messages from err.php -->
        <?php include 'err.php'; ?>
        
        <!-- Success message -->
        <?php if (!empty($congra)): ?>
        <div class="success-msg">
            <?php echo htmlspecialchars($congra); ?>
        </div>
        <?php endif; ?>
        
        <!-- Signup form -->
        <form action="signup.php" method="post">
            <input type="text" name="fname" placeholder="Enter firstname" required 
                   value="<?php echo htmlspecialchars($fname); ?>">
            
            <input type="text" name="lname" placeholder="Enter lastname" required 
                   value="<?php echo htmlspecialchars($lname); ?>">
            
            <input type="email" name="email" placeholder="Enter email" required 
                   value="<?php echo htmlspecialchars($email); ?>">
            
            <div class="sex-label">sex</div>
            <div class="radio-option">
                <input type="radio" name="sex" id="male" value="Male" required 
                       <?php echo ($sex == 'Male') ? 'checked' : ''; ?>>
                <label for="male">Male</label>
            </div>
            <div class="radio-option">
                <input type="radio" name="sex" id="female" value="Female" required 
                       <?php echo ($sex == 'Female') ? 'checked' : ''; ?>>
                <label for="female">Female</label>
            </div>
            
            <input type="password" name="pass1" placeholder="Enter password" required>
            
            <input type="password" name="pass2" placeholder="Confirm password" required>
            
            <input type="submit" value="Signup" name="Signup">
            
            <div style="margin-top: 15px; text-align: center;">
                Already a member? <a href="login.php">Login</a>
            </div>
        </form>
    </div>
</body>
</html>