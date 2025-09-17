<?php
require __DIR__ . "/config.php"; // Include database configuration

$stmt = $mysqli->prepare("SELECT * FROM login WHERE name = ?"); 
$stmt->bind_param("s", $_POST["name"]); // Bind username as string
$stmt->execute();
$result = $stmt->get_result();
$login = $result->fetch_assoc();

if ($login) {
  if (password_verify($_POST["password"], $login["password"])) {  // INCORRECT: Should use password_hash
    session_start();

    $_SESSION["user_id"] = $login["id"];

    header("Location: ujian_data.php");
    exit;
  }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background-color: chartreuse; " class="text-center">
<div class="bag">
    <div>
        <h1>LOGIN</h1>
        <p style="font-size: 10px;">Login if you already have account</p>
    </div>
    <form action="" method="post">
        <div>
            <input class="mt-3" placeholder="Username" type="text" id="name" name="name">
        </div>
        <div>
            <input class="mt-3" placeholder="Password" type="password" id="password" name="password">
        </div>
        <button class="simpan buttonn  mt-4" type="submit" id="btnlogin" name="login">Login</button>
    </form>
    <p style="font-size: 12px;" class="my-2">Don't have Account?
            <a href="register.html">Register</a>
</p>
</div>
</body>
</html>