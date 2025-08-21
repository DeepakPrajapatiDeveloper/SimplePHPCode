<?php
$connect = mysqli_connect("localhost","root","","deepsea");
?>

<?php
if ($connect) {
 if(isset($_POST["registration"])) {

  $name   = strtolower($_POST["name"]);
  $email  = strtolower($_POST["email"]);
  $course = strtolower($_POST["course"]);
  $mobile = $_POST["mobile"];
  $pswd   = $_POST["pswd"];

  $sql = "INSERT INTO storeinfo VALUES ('$name','$email','$pswd',$mobile,'$course')";
  $query = mysqli_query($connect, $sql);
   
  if($query){
    echo "<script>alert('Registration Successful')</script>";
    header('location:login.php');
  }else{
  echo "Registration Failed";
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
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="box">
        <form method="post">
            <center>
                <h2 class="header">Registration</h2>
            </center>
            <table cellspacing="5px" cellpadding="15px">
                <tr>
                    <th>Name</th>
                    <td><input type="text" name="name" /></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><input type="email" name="email" /></td>
                </tr>
                <tr>
                    <th>Mobile</th>
                    <td><input type="number" name="mobile" /></td>
                </tr>
                <tr>
                    <th>Course</th>
                    <td>
                        <select name="course">
                            <option>-- select course --</option>
                            <option value="bca">BCA</option>
                            <option value="bba">BBA</option>
                            <option value="bfa">BFA</option>
                            <option value="bsc">BSC</option>
                            <option value="ba">BA</option>
                            <option value="mca">MCA</option>
                            <option value="mba">MBA</option>
                            <option value="mfa">MFA</option>
                            <option value="msc">MSC</option>
                            <option value="ma">MA</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th>Create Password</th>
                    <td><input type="text" name="pswd" /></td>
                </tr>
            </table>
            <center>
                <p>
                    <input type="submit" value="Submit" name="registration" class="btn" />
                </p>
            </center>
            <p><a href="login.php" target="_blank">already have account ?</a></p>
        </form>
    </div>
</body>

</html>