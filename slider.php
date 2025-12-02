<!-- slider.php -->
<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<style>
/* Slider container */
.slider-container { width: 500px; overflow: hidden; position: relative; }
/* Inner slides */
.slides { display: flex; transition: transform 0.5s ease; }
/* Each form */
.form-slide { width: 500px; padding: 20px; }
button.switch { margin-top: 10px; }
</style>
</head>
<body>
<div class="slider-container">
    <div class="slides">
        <div class="form-slide">
            <h2>Login</h2>
            <form method="post" action="login.php">
                <input name="email" placeholder="Email">
                <input name="password" type="password" placeholder="Password">
                <button>Login</button>
            </form>
            <button class="switch" onclick="goRegister()">Go to Register</button>
        </div>
        <div class="form-slide">
            <h2>Register</h2>
            <form method="post" action="register.php">
                <input name="name" placeholder="Name">
                <input name="email" placeholder="Email">
                <input name="password" type="password" placeholder="Password">
                <button>Register</button>
            </form>
            <button class="switch" onclick="goLogin()">Go to Login</button>
        </div>
    </div>
</div>

<script>
const slides = document.querySelector('.slides');
function goRegister() { slides.style.transform = 'translateX(-500px)'; }
function goLogin() { slides.style.transform = 'translateX(0)'; }
</script>
</body>
</html>
