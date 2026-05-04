<?php
require_once "validate.php";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$email = $_POST['email'] ?? '';
$name = $_POST['name'] ?? '';
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';
$phone = $_POST['phone'] ?? '';
$url = $_POST['url'] ?? '';
$validator = new Validate();
$validator->required($email, "email");
$validator->validateEmail($email, "email");
$validator->required($name, "name");
$validator->required($password, "password");
$validator->validatepassword($password, "password");
$validator->required($password_confirm, "confirm_password");
$validator->validateconfirmPassword($password, $password_confirm, "confirm_password");
$validator->required($phone, "phone");
$validator->validatephone($phone, "phone");
$validator->required($url, "url");
$validator->validate_url($url, "url");
$errors = $validator->getErrors();
if (empty($errors)) {
  
 echo 
  "<p class='success'>Form submitted successfully ✅</p>";
} else {
      
echo "<p class='error'>Validation failed with the following errors:</p>";
     echo "<pre>";
print_r($errors);
      echo "</pre>";
}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>validation form </title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    
<h2>Validation Class</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Enter your name" value="<?= $_POST['name'] ?? '' ?>"><br>

    <input type="email" name="email" placeholder="Enter your email" value="<?= $_POST['email'] ?? '' ?>"><br>

    <input type="password" name="password" placeholder="Enter password" value="<?= $_POST['password'] ?? '' ?>"><br>

    <input type="password" name="password_confirm" placeholder="Confirm password" value="<?= $_POST['password_confirm'] ?? '' ?>"><br>

    <input type="text" name="phone" placeholder="Enter phone" value="<?= $_POST['phone'] ?? '' ?>"><br>

    <input type="text" name="url" placeholder="Enter website" value="<?= $_POST['url'] ?? '' ?>"><br>

    <button type="submit">Submit</button>
</form>
</body>
</html>