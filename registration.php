<?php
$nameErr = $emailErr = $passwordErr = $confirmErr = "";
$success = "";
$formSubmitted = ($_SERVER["REQUEST_METHOD"] == "POST");

$name = $email = "";

if ($formSubmitted) {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];
    $valid = true;

    if (empty($name)) { $nameErr = "Name is required."; $valid = false; }

    if (empty($email)) { 
        $emailErr = "Email is required."; 
        $valid = false; 
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format."; 
        $valid = false;
    }

    if (empty($password)) { 
        $passwordErr = "Password is required."; 
        $valid = false; 
    } elseif (strlen($password) < 5) {
        $passwordErr = "Password must be at least 5 characters."; 
        $valid = false;
    }

    if ($password !== $confirm) { 
        $confirmErr = "Passwords do not match."; 
        $valid = false; 
    }

    if ($valid) {
        $users = json_decode(file_get_contents("users.json"), true) ?? [];
        
        $emailExists = false;
        foreach ($users as $user) {
            if ($user["email"] === $email) {
                $emailExists = true;
                break;
            }
        }

        if ($emailExists) {
            $emailErr = "This email is already registered.";
            $valid = false;
        }
    }

    if ($valid) {
        $users[] = [
            "name" => $name,
            "email" => $email,
            "password" => password_hash($password, PASSWORD_DEFAULT) 
        ];

        file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT));

        $success = "Registration successful!";
        $name = $email = ""; 
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 class="page-title">User Registration</h2>

<?php
if (!empty($success)) {
    echo '<div class="success-box">'.$success.'</div>';
}
?>

<div class="form-container">

<form method="POST" autocomplete="off"> 
    
    <label>Name:</label>
    <input type="text" name="name" 
    value="<?php echo ($formSubmitted ? htmlspecialchars($name) : ''); ?>"
    placeholder="<?php echo ($formSubmitted ? $nameErr : ''); ?>"
    autocomplete="off"> <label>Email:</label>
    <input type="email" name="email"
    value="<?php echo ($formSubmitted ? htmlspecialchars($email) : ''); ?>"
    placeholder="<?php echo ($formSubmitted ? $emailErr : ''); ?>"
    autocomplete="off"> <label>Password:</label>
    <input type="password" name="password"
    placeholder="<?php echo ($formSubmitted ? $passwordErr : ''); ?>"
    autocomplete="off"> <label>Confirm Password:</label>
    <input type="password" name="confirm"
    placeholder="<?php echo ($formSubmitted ? $confirmErr : ''); ?>"
    autocomplete="off"> <button type="submit">Register</button>
</form>

</div>

</body>
</html>