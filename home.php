<?php

session_start();

$connect = mysqli_connect("localhost","root","","deepsea");

?>

<?php

$name=$_SESSION['name'];
$email=$_SESSION['email'];    
$_SESSION['email']=$email;   
if(isset($_POST['logout'])){
  
    header('location:login.php');
}

?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="box">
        <form method="post">
            <p>
                <input type="submit" value="Log Out" name="logout" class="btn pos" />
            </p>
            <h2 class="header space">Welcome,<br> <span class="name"><?php echo @$name; ?></span></h2>
        </form>
        <p>
            <a href="changpassword.php" target="_blank">Change Password ?</a>
        </p>
    </div>
</body>

</html>