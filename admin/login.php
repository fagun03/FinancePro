<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once dirname(__DIR__) . '/includes/db.php';

if(!isset($conn))
{
    die("Database connection not available.");
}

$error = "";

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query =
    mysqli_query(
    $conn,
    "SELECT * FROM admins
    WHERE username='$username'
    AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0)
{
    $_SESSION['admin'] = $username;

    echo "Login Successful";
    
    header("Location: dashboard.php");
    exit();
}
    else
    {
        $error =
        "Invalid Username or Password";
    }
}

?>

<!DOCTYPE html>

<html>

<head>

<title>
Admin Login
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{

background:
linear-gradient(
135deg,
#0d6efd,
#091122
);

height:100vh;

display:flex;

justify-content:center;

align-items:center;
}

.login-box{

background:white;

padding:40px;

width:420px;

border-radius:20px;

box-shadow:
0 15px 40px
rgba(0,0,0,.2);
}

.logo{

font-size:30px;

font-weight:bold;

color:#0d6efd;

text-align:center;

margin-bottom:20px;
}

</style>

</head>

<body>

<div class="login-box">

<div class="logo">

FinancePro Admin

</div>

<?php
if($error!="")
{
?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php } ?>

<form method="POST">

<label>
Username
</label>

<input
type="text"
name="username"
class="form-control mb-3"
required>

<label>
Password
</label>

<input
type="password"
name="password"
class="form-control mb-4"
required>

<button
name="login"
class="btn btn-primary w-100">

Login

</button>

</form>

</div>

</body>

</html>