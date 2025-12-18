<?php
$welcome_message = "Welcome Guest!";

if (isset($_POST["submit"])) {
    $username = $_POST["username"];
    setcookie("user", $username, time() + 3600, "/");
    $welcome_message = "Welcome " . $username;
}

if (isset($_COOKIE["user"])) {
    $welcome_message = "Welcome " . $_COOKIE["user"];
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>การใช้ Cookie</title>
</head>
<body>

<h1><?php echo $welcome_message; ?></h1>

<form method="post">
    <label for="username">Enter Your UserName:</label><br>
    <input type="text" id="username" name="username" required>
    <br><br>
    <button type="submit" name="submit">Submit</button>
</form>

</body>
</html>
