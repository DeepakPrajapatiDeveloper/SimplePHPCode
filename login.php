<?php
$connect = mysqli_connect("localhost","root","","deepsea");
session_start();    
?>

<?php
if ($connect) {
 if(isset($_POST["login"])) {

  $email = strtolower($_POST['email']);
  $pswd  = $_POST['pswd'];
  
  $sql   = "SELECT * FROM storeinfo";
  $query = mysqli_query( $connect,$sql);
  $status=true;

  while($row = mysqli_fetch_array( $query ) ) {
            
        if($row['email'] == $email && $row['pswd']==$pswd) {
            // echo "<script>alert('login successful')</script>";
            $_SESSION['name'] = $row['name'];
            $_SESSION['email'] = $row['email'];
            header('location:home.php');
            $status=false;
        }
          
    }
  }
    if(@$status){
            echo "<script>alert('Login Failed!  !')</script>";
    }

} else {
 echo "DATABASE not connected !";
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="box">
        <form method="post">
            <center>
                <h2 class="header">Login</h2>
            </center>
            <p class="temp">Email</p>
            <p class="temp"><input type="email" name="email" placeholder="Enter your email id ..."></p>
            <p class="temp">Password</p>
            <p class="temp"><input type="password" name="pswd" placeholder="Enter your password ..."></p>
            <center>
                <p><input type="submit" value="Login" name="login" class="btn"></p>
            </center>
            <p><a href="registration.php" target="_blank">create new account ?</a></p>
            <p><a href="forgetpassword.php" target="_blank">Forget password</a></p>
        </form>
    </div>

</body>

</html>