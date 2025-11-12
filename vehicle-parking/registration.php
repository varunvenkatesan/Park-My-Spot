<?php
session_start();
if (isset($_SESSION["user"])) {
   header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Registration </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />


<link rel="stylesheet" href="register&login.css" />
    <style>
     .container {
  position: relative;
  top: 40px;
  max-width: 700px;
  width: 100%;
  background: #fff;
  padding: 23px;
  border-radius: 30px;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
}
      .fa-user{
  position: absolute;
  top: 120px;
  left:40px ;
  
}

.fa-envelope{
  position: absolute;
  top: 212px;
  left:40px ;
  z-index: 999;
}
.lock1{
  position: absolute;
  top: 212px;
  left:375px ;
  z-index: 999;
}
.lock2{
  position: absolute;
  top: 301px;
  left:325px ;
  z-index: 999;
}
.phone1{
  position: absolute;
  top: 301px;
  left:40px ;
  z-index: 999;
}
.phone2{
  position: absolute;
  top: 301px;
  left:375px ;
  z-index: 999;
}
.fa-location-dot{
  position: absolute;
  top: 395px;
  left:40px ;
  z-index: 999;
}
    </style>
  </head>
<body>

<div class="head1">
      
      <div class="head2">  
  
        <a href=""><img class="logo" src="logo(1).jpeg"></a>
        <a href=""><img class="ln"src="logo name.png" alt=""></a>
        <ul>
            <li> <a href="home.html" class="a">Home<span></span></a></li>
            <li> <a href="contactus.php" class="a">Contact Us<span></span></a></li>
            
            
         

            <li class="si"><a href="login.php" >Sign in</a></li>
        </ul>
        
         </div>
     </div>





    <section class="container">
      <header>Register</header>
        <?php
        if (isset($_POST["submit"])) {
           $fullName = $_POST["fullname"];
           $email = $_POST["email"];
           $password = $_POST["password"];
           $passwordRepeat = $_POST["repeat_password"];
           
           $passwordHash = password_hash($password, PASSWORD_DEFAULT);

           $errors = array();
           
           if (empty($fullName) OR empty($email) OR empty($password) OR empty($passwordRepeat)) {
            array_push($errors,"All fields are required");
           }
           if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            array_push($errors, "Email is not valid");
           }
           if (strlen($password)<8) {
            array_push($errors,"Password must be at least 8 charactes long");
           }
           if ($password!==$passwordRepeat) {
            array_push($errors,"Password does not match");
           }
           require_once "database.php";
           $sql = "SELECT * FROM users WHERE email = '$email'";
           $result = mysqli_query($conn, $sql);
           $rowCount = mysqli_num_rows($result);
           if ($rowCount>0) {
            array_push($errors,"Email already exists!");
           }
           if (count($errors)>0) {
            foreach ($errors as  $error) {
                echo "<div class='alert alert-danger'>$error</div>";
            }
           }else{
            
            $sql = "INSERT INTO users (full_name, email, password) VALUES ( ?, ?, ? )";
            $stmt = mysqli_stmt_init($conn);
            $prepareStmt = mysqli_stmt_prepare($stmt,$sql);
            if ($prepareStmt) {
                mysqli_stmt_bind_param($stmt,"sss",$fullName, $email, $passwordHash);
                mysqli_stmt_execute($stmt);

                echo "<script type='text/javascript'>alert('Your account has been successfully activated !');</script>";
            }else{
                die("Something went wrong");
            }
           }
          

        }
        ?>
        <form action="registration.php" method="post" class="form">
            
            <div class="input-box">
                <label for="fullname">User Name</label>
                <input type="text" class="form-control" name="fullname" placeholder="Enter User Name:">
            </div>
            <div class="input-box">
            <label for="email">Email Address</label>
                <input type="emamil" class="form-control" name="email" placeholder="Enter Email:">
            </div>
            <div class="column">
            <div class="input-box">
            <label for="password">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Enter Password:">
            </div>
            <div class="input-box">
            <label for="repeat_password">Confirm Password</label>
                <input type="password" class="form-control" name="repeat_password" placeholder=" Enter Confirm Password:">
            </div>
            </div>
            
                <input type="submit" class="btn btn-primary" value="Register" name="submit">
                <div class="lp">Already Registered <a href="login.php">Login Here</a></div>
                
  
        </form>
    </section>
</body>
</html>