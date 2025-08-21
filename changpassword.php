<?php
$connect = mysqli_connect("localhost","root","","deepsea");
session_start();    
?>

<?php
if ($connect) {
    if(isset($_POST["changPass"])) {
      
        $oldPass = $_POST['oldPass'];
        $newPass = $_POST['newPass'];
        $email = $_SESSION['email'];

        $sql = "SELECT * FROM storeinfo";
        $query = mysqli_query( $connect,$sql);
        
        $status = true;
        while($row = mysqli_fetch_array( $query )) {
        if($row['pswd'] == $oldPass && $email==$row['email']) {

            $sql1 = "UPDATE storeinfo SET pswd='$newPass' WHERE email='$email'";
            $query1 = mysqli_query( $connect,$sql1);
            $status = false;
            echo "<script>alert('Password changed successful')</script>";      
            header('location:login.php');
            
        }
    } 
    if($status){    
        echo "<script>alert('Password changed failed! ')</script>";
    }
} 
} else {
 echo "DATABASE not connected !";
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Change Password</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="box">
        <form method="post">
            <center>
                <h2 class="header">Change Password</h2>
            </center>
            <p class="temp">Old Password</p>
            <p class="temp">
                <input type="text" name="oldPass" placeholder="Enter old password ..." />
            </p>
            <p class="temp">New Password</p>
            <p class="temp">
                <input type="text" name="newPass" placeholder="Enter new password ..." />
            </p>
            <center>
                <p><input type="submit" value="Update" name="changPass" class="btn" /></p>
            </center>

        </form>
        <p>
            <a class="chang" href="forgetpassword.php" target="_blank">Get Old Password ?</a>
        </p>
    </div>
</body>

</html>