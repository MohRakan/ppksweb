<?php

// Ini kodingan biar masuk ke database
if (empty($_POST["name"])) {
    die("Name is Required");
}

if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    die("Valid Email Required");
}

if (strlen($_POST["password"]) < 8) {
    die("Password must be at least 8 characters");
}

if ($_POST["password"] !== $_POST["password_confirmation"]) {
    die("Password must match");
}

// untuk menyembunyikan password di database
$password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

// konekinin file php 'database_register.php 
require __DIR__ . "/database_register.php";

// Check for successful database connection
if (!$mysqli) {
    die("Connection failed: " . mysqli_connect_error());
}

// Buat ngecek sqlnya sesuai atau enggak
$sql = "INSERT INTO login (name, email, password_hash) VALUES (?, ?, ?)";
if (!$stmt = $mysqli->prepare($sql)) {
    die("SQL error (prepare): " . $mysqli->error);
}

// Bind parameter dengan aman
$stmt->bind_param("sss", $_POST["name"], $_POST["email"], $password_hash);

// Execute the prepared statement with error handling
if (!$stmt->execute()) {
    $error = $stmt->error;
    if ($error ) {
        echo "<script>window.alert('Username/Email Telah terpakai');
        window.location='register.html';</script>";
    } else {
        echo "<script>window.alert('Register successful');
        window.location='login.php';</script>". $error;
    }
}






// Close the prepared statement 
$stmt->close();

// Close the database connection (optional but good practice, assuming it's done in database_register.php)
// mysqli_close($mysqli);

?>
