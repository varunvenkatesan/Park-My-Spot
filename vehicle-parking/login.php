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
  max-width: 500px;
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
      <header>Login</header>
        <?php
        if (isset($_POST["login"])) {
           $email = $_POST["email"];
           $password = $_POST["password"];
            require_once "database.php";
            $sql = "SELECT * FROM users WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
            if ($user) {
                if (password_verify($password, $user["password"])) {
                    session_start();
                    $_SESSION["user"] = "yes";
                    header("Location: index.php");
                    die();
                }else{
                    echo "<div class='alert alert-danger'>Password does not match</div>";
                }
            }else{
                echo "<div class='alert alert-danger'>Email does not match</div>";
            }
        }
        ?>
      <form action="login.php" method="post"class="form">
      <div class="input-box">
        <label for="email">Email Address</label>
            <input type="email" placeholder="Enter Email:" name="email" class="form-control">
        </div>
        <div class="input-box">
        <label for="email">Password</label>
            <input type="password" placeholder="Enter Password:" name="password" class="form-control">
        </div>
       
            <input type="submit" value="Login" name="login" class="btn btn-primary">
        
     
     <div  class="lp">Not registered yet <a href="registration.php">Register Here</a></div>
     </form>
    </section>
</body>
</html>