<?php

$full_name = "";
$email = "";
$password = "";
$phone = "";
$address = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
}
?>
<!-- *********************************************** -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <title>Register</title>
</head>

<body>
    <section class="section">
        <h1>Register Yourself</h1>
        <div class="section-container">
            <form action="register.php" method="post">

                <div class="form-group">
                    <label for="full_name" class="control-label">Full Name</label>
                    <div class="control-group">
                        <input type="text" class="form-control" id="full_name" name="full_name"
                            placeholder="Enter your full name!">
                        <span class="error">error message here</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email" class="control-label">Full Name</label>
                    <div class="control-group">
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="Enter your email here!">
                        <span class="error">error message here</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="control-label">Full Name</label>
                    <div class="control-group">
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Enter your password here!">
                        <span class="error">error message here</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone" class="control-label">Full Name</label>
                    <div class="control-group">
                        <input type="text" class="form-control" id="phone" name="phone"
                            placeholder="Enter your phone number here!">
                        <span class="error">error message here</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address" class="control-label">Full Name</label>
                    <div class="control-group">
                        <input type="text" class="form-control" id="address" name="address"
                            placeholder="Enter your phone number here!">
                        <span class="error">error message here</span>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn">Register</button>
                </div>
            </form>
        </div>
    </section>
</body>

</html>