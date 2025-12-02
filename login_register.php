<?php
session_start();
require 'db.php';

$errors = [];
$success = '';

// Handle registration
if(isset($_POST['register'])){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if(!$name || !$email || !$password || !$role){
        $errors[] = "All fields are required.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Invalid email address.";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        if($stmt->fetch()){
            $errors[] = "Email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
            if($stmt->execute([$name,$email,$hashed,$role])){
                $success = "Registration successful. You can now login.";
            } else {
                $errors[] = "Registration failed.";
            }
        }
    }
}

// Handle login
if(isset($_POST['login'])){
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if(!$email || !$password){
        $errors[] = "All fields required";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if($user['role'] === 'admin'){
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $errors[] = "Invalid email or password";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Tech Shop Login/Register</title>
<link rel="stylesheet" href="style.css">
<style>
/* ===========================
   Tech Slider Login/Register
=========================== */
body {
    background: #0f111a;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #eee;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.slider-container {
    width: 380px;
    background: #1c1f2a;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0,255,255,0.4);
    overflow: hidden;
    position: relative;
}

.slider-toggle {
    display: flex;
    justify-content: space-around;
    background: #111;
}

.slider-toggle label {
    flex: 1;
    padding: 12px;
    text-align: center;
    cursor: pointer;
    font-weight: bold;
    color: #0ff;
    transition: 0.3s;
}

.slider-toggle label:hover {
    background: #0ff;
    color: #111;
}

input[name="slider"] {
    display: none;
}

.slider-inner {
    display: flex;
    width: 200%;
    transition: transform 0.6s;
}

#login:checked ~ .slider-inner {
    transform: translateX(0%);
}

#register:checked ~ .slider-inner {
    transform: translateX(-50%);
}

.form-panel {
    width: 50%;
    padding: 30px;
    box-sizing: border-box;
}

.form-panel h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #0ff;
    text-shadow: 0 0 6px #0ff;
}

.form-panel input, .form-panel select {
    width: 100%;
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #0ff;
    background: #1c1f2a;
    color: #eee;
}

.form-panel button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 6px;
    background: #0ff;
    color: #111;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.form-panel button:hover {
    background: #0cc;
}

.errors, .success {
    background: rgba(255,255,255,0.1);
    padding: 10px;
    border-left: 4px solid #0ff;
    margin-bottom: 12px;
}
</style>
</head>
<body>

<div class="slider-container">
    <!-- Radio toggle -->
    <div class="slider-toggle">
        <label for="login">Login</label>
        <label for="register">Register</label>
    </div>

    <input type="radio" name="slider" id="login" checked>
    <input type="radio" name="slider" id="register">

    <div class="slider-inner">
        <!-- LOGIN PANEL -->
        <div class="form-panel">
            <h2>Login</h2>
            <?php if($errors): ?>
                <div class="errors">
                    <?php foreach($errors as $err) echo htmlspecialchars($err)."<br>"; ?>
                </div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="success"><?=htmlspecialchars($success)?></div>
            <?php endif; ?>
            <form method="post">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
            </form>
        </div>

        <!-- REGISTER PANEL -->
        <div class="form-panel">
            <h2>Register</h2>
            <?php if($errors): ?>
                <div class="errors">
                    <?php foreach($errors as $err) echo htmlspecialchars($err)."<br>"; ?>
                </div>
            <?php endif; ?>
            <form method="post">
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role" required>
                    <option value="">Select Role</option>
                    <option value="customer">Customer</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" name="register">Register</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
