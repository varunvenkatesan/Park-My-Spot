<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  	<title>Park My Spot</title>
  <link rel="icon" type="image/png" href="Top_bar_logo.png" >
      
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.5/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="icon" type="image/png" href="Top_bar_logo.png" >
<script src="https://kit.fontawesome.com/d8cfbe84b9.js" crossorigin="anonymous"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

    <link rel="stylesheet" href="registration.css">

    <style>
      .container {
  position: relative;
  top: 40px;
  padding:50px 20px 50px 20px ;
  max-width: 500px;
  width: 100%;
  background: #fff;

  border-radius: 30px;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
}
    </style>
</head>
<body>
<div class="head1">
      
      <div class="head2">  
  
        <a href=""><img class="logo" src="logo(1).jpeg"></a>
        <a href=""><img class="ln"src="logo name.png" alt=""></a>
         <ul>
             <li> <a href="index.php" class="a">Home<span></span></a></li>
             <li> <a href="slot.html" class="a">Choose your slots<span></span></a></li>
         <li><a href="entry.php" class="a">Vehicle entry<span></span></a></li>
         <li><a href="otp.php" class="a">Booking details<span></span></a></li>
             <li><a href="feedback.php" class="a">Rate us<span></span></a></li>
             <li class="si"><a href="index.php">Sign in</a></li>
         </ul>
         </div>
     </div>
   
     <section class="container">
      <header>verification number</header>
          <form action="booking.php" method="post" class="form">
          <div class="input-box">
     
                <input type="emamil" class="form-control" name="searchdata" placeholder="Enter verification number">
            </div>
                
      
              <center><button type="submit" name="submit" class="btn btn-success">Check Status</button></center>
            </form>
     </section>
    
</body>
</html>