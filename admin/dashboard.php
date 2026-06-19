<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include('../includes/db.php');

/* Contact Count */

$contactResult = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM contacts"
);

$contacts = mysqli_fetch_assoc($contactResult);

/* Blog Count */

$blogResult = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM blogs"
);

$blogs = mysqli_fetch_assoc($blogResult);

?>


<!DOCTYPE html>

<html>

<head>

<title>
Admin Dashboard
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
background:#f4f7fb;
}

.sidebar{

position:fixed;

width:250px;

height:100%;

background:#091122;

padding-top:20px;
}

.sidebar h3{

color:white;

text-align:center;

margin-bottom:30px;
}

.sidebar a{

display:block;

padding:15px 25px;

color:white;

text-decoration:none;
}

.sidebar a:hover{

background:#0d6efd;
}

.main{

margin-left:250px;

padding:30px;
}

.card-box{

background:white;

padding:25px;

border-radius:15px;

box-shadow:
0 10px 25px
rgba(0,0,0,.08);
}

</style>

</head>

<body>

<div class="sidebar">

<h3>
FinancePro
</h3>

<a href="#">
<i class="fas fa-chart-line"></i>
 Dashboard
</a>

<a href="#">
<i class="fas fa-blog"></i>
 Blogs
</a>

<a href="#">
<i class="fas fa-cogs"></i>
 Services
</a>

<a href="#">
<i class="fas fa-envelope"></i>
 Inquiries
</a>

<a href="logout.php">
<i class="fas fa-sign-out-alt"></i>
 Logout
</a>

</div>

<div class="main">

<h2>
Welcome,
<?php echo $_SESSION['admin']; ?>
</h2>

<br>

<div class="row">

<div class="col-md-4">

<div class="card-box">

<h5>
Total Inquiries
</h5>

<h2>

<?php
echo $contacts['total'];
?>

</h2>

</div>

</div>

<div class="col-md-4">

<div class="card-box">

<h5>
Blog Posts
</h5>

<h2>

<?php
echo $blogs['total'];
?>

</h2>

</div>

</div>

<div class="col-md-4">

<div class="card-box">

<h5>
Website Status
</h5>

<h2>
Online
</h2>

</div>

</div>

</div>

<br><br>

<div class="card-box">

<h4>
Recent Contact Inquiries
</h4>

<br>

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Date</th>

</tr>

<?php

$result =
mysqli_query(
$conn,
"SELECT * FROM contacts
ORDER BY id DESC
LIMIT 10"
);

while(
$row =
mysqli_fetch_assoc($result)
)
{

?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo $row['name']; ?>
</td>

<td>
<?php echo $row['email']; ?>
</td>

<td>
<?php echo $row['phone']; ?>
</td>

<td>
<?php echo $row['created_at']; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

<br>

<div class="card-box">

<h4>
Website Analytics
</h4>

<canvas id="myChart"></canvas>

</div>

</div>

<script>

const ctx =
document.getElementById('myChart');

new Chart(ctx, {

type:'bar',

data:{

labels:[
'Jan',
'Feb',
'Mar',
'Apr',
'May',
'Jun'
],

datasets:[{

label:'Inquiries',

data:[
10,
25,
15,
40,
30,
55
]

}]

}

});

</script>

</body>

</html>