<?php
 require __DIR__ . "/database_register.php";

 $stmt = $mysqli->prepare("SELECT * FROM login WHERE name = ?"); 
 $stmt->bind_param("s", $_POST["name"]); // Bind username as string
 $stmt->execute();
 $result = $stmt->get_result();
 $login = $result->fetch_assoc();
 
 
  if ($login){
    if (password_verify($_POST["password"], $login["password_hash"])); 
    session_start();

    $_SESSION["user_id"] = $login["id"];

    header("Location: index.php");
    exit;
  }


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="menu.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <title>login</title>
</head>
<body style="background-color: rgb(197, 228, 255);">
    <div class="container-fluid ">
    <div class="row bg text-center"> 
        <div class="col-lg px-5">
    <div class="center">
    <h3>Login Account</h3>
    <p class="">Login if you have account</p>

    <form action="" method="post">
        <div>
            <input class="mt-3" placeholder="Username" type="text" id="name" name="name">
        </div>
        <div>
            <input class="mt-3" placeholder="Password" type="password" id="password" name="password">
        </div>
        <button class="simpan buttonn  mt-4" type="submit" id="btnlogin" name="login">Login</button>
    </form>
</div>
</div>
<div class="col-lg-5 px-5 align-self-center">
    <div>
    <h1 style="font-size: 20px;">Dont have account?</h1>
    <h5 class="h55">Click button below to register</h5>
    <a href="register.html">
    <button class="buttonnn">Register</button>
</a>
    </div>
</div>
</div>
</div>
</body>
</html>