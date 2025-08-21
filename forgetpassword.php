<?php

        $connect = mysqli_connect("localhost","root","","deepsea");

?>

<?php
if ($connect) {
 if(isset($_POST["forgetPass"])) {

        $name  = strtolower($_POST['name']);
        $email = strtolower($_POST['email']);
        $password="";

        $sql = "SELECT * FROM storeinfo";
        $query = mysqli_query( $connect,$sql);  
        
        $status = true;
        while($row=mysqli_fetch_array( $query )) {
        if($row['name'] == $name && $email==$row['email']) {
            $password=$row['pswd'];
            $status = false;
        }  
    }
    if($status){    
            echo "<script>alert(' Invalid Name or Email ! ')</script>";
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
    <title>Recover Forget Password</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="box">
        <form method="post">
            <center>
                <h2 class="header">Recover Password</h2>
            </center>
            <p class="temp">Name</p>
            <p class="temp">
                <input type="text" name="name" placeholder="Enter your name ..." />
            </p>
            <p class="temp">Email </p>
            <p class="temp">
                <input type="email" name="email" placeholder="Enter your email  ..." />
            </p>
            <center>
                <p>
                    <input type="submit" value="Get Password" name="forgetPass" class="btn" />
                </p>
                <p class="temp get"><?php echo@$password; ?> </p>
            </center>
        </form>
    </div>
</body>

</html>