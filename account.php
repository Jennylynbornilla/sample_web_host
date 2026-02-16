<!DOCTYPE html>
<html lang="en">

<?php include 'includes/header.php';?>
<head>
<style>
	body {
    background: radial-gradient(#fff, #f5e1fd);
    margin-top: 0px;
    padding: 0px 0;
}
</style>
</head>

<body>
    <div class="header">
        <div class="container">
        <?php include 'includes/navbar.php'; ?>
    </div>
</div>

    <!-- Account Page -->
    <div class="account-page">
        <div class="container">
            <div class="row">
                <div class="col-2">
                    <img src="images/ebilihome.png" width="100%">
                </div>
                <div class="col-2">
                    <div class="form-container">
                        <div class="form-btn">
                            <span onclick="login()">Login</span>
                            <span onclick="signup()">Signup</span>
                            <hr id="Indicator">
                        </div>
                        
                        <!-- Signup Form -->
                        <form id="SignupForm" action="signup.php" method="post" enctype="multipart/form-data">
                            <input type="text" name="username" placeholder="Username" required>
                            <input type="email" name="email" placeholder="Email" required>
                            <input type="password" name="password" placeholder="Password" required>
                            <button type="submit" class="btn">Signup</button>
                        </form>

                        <!-- Login Form -->
                        <form id="LoginForm" action="login.php" method="post">
                            <input type="text" name="username" placeholder="Username" required>
                            <input type="password" name="password" placeholder="Password" required>
                            <button type="submit" class="btn">Login</button>
                            <a href="#">Forgot Password?</a>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php';?>

    <!-- Javascript -->
    <script>
        var MenuItems = document.getElementById("MenuItems");
        MenuItems.style.maxHeight = "0px";
        function menutoggle() {
            if (MenuItems.style.maxHeight == "0px") {
                MenuItems.style.maxHeight = "200px";
            } else {
                MenuItems.style.maxHeight = "0px";
            }
        }

        // Toggle Form
        var LoginForm = document.getElementById("LoginForm");
        var SignupForm = document.getElementById("SignupForm");
        var Indicator = document.getElementById("Indicator");

        function signup() {
            SignupForm.style.transform = "translateX(0px)";
            LoginForm.style.transform = "translateX(0px)";
            Indicator.style.transform = "translateX(100px)";
        }

        function login() {
            SignupForm.style.transform = "translateX(300px)";
            LoginForm.style.transform = "translateX(300px)";
            Indicator.style.transform = "translateX(0px)";
        }
    </script>

</body>

</html>
