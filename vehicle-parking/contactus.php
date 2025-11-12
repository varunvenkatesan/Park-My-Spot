<html>

<head>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="contactus.css" rel="stylesheet" type="text/css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet"href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
   
</head>

<body>
	<div class="head2">  

        <a href=""><img class="logo" src="project images/logo(1).jpeg"></a>
        <a href=""><img class="ln"src="project images/logo name.png" alt=""></a>
         <ul>
             <li> <a href="home.html" class="a">Home<span></span></a></li>
             <li> <a href="contactus.html" class="a">contact Us<span></span></a></li>
          
 
             <li class="si"><a href="login.php" >Sign in</a></li>
         </ul>
         </div>



		<div class="inner-container">
			<div class="tile1">
				<div class="tile1-heading">Get in touch</div>
				<div class="form-row">We are here for you! How can we help?</div>
				<form action="contactusconnection.php" method="post">
					<div class="form-row">
						<input type="text" class="form-field" name="name" placeholder="Enter your name">
					</div>
					<div class="form-row">
						<input type="text" name="email" class="form-field" placeholder="Enter your email address">
					</div>
					<div class="form-row">
						<textarea class="form-field" name="message" placeholder="Go ahead we are listening..."></textarea>
					</div>
					<div class="form-row">
						<button type="submit" class="form-field btn" value="Submit"> Submit</button>
					</div>
				</form>
			</div>
			<div class="tile2">
				<div class="tile2-image">
					<img src="contact.jpg" width="70px">
				</div>
				<div>
					<div class="form-row">
						<img src="phone.png" class="contact-image"><span>+91987545678</span>
					</div>
					<div class="form-row">
						<img src="mail.png" class="contact-image"><span>parkmyspot@gmail.com</span>
					</div>
				</div>
			</div>
		</div>
	</div>


      <script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>




</body>
</html>


