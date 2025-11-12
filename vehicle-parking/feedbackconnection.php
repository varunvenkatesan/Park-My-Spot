<?php
 if(!isset($_POST['submit']))
 {
  $rating=$_POST['rating'];
  $opinion=$_POST['opinion'];
 
  $con=mysqli_connect("localhost","root","","vehicle-parking-db");
 $sql= ("INSERT INTO feedbacktable(rating,opinion)VALUES('$rating','$opinion')");
 $result=mysqli_query($con,$sql);
 if($result)
 {
    echo "<script type='text/javascript'>alert('Your feedback send successfully  Thank you for your feedback ');</script>";
    echo "<script type='text/javascript'> document.location = 'feedback.php'; </script>";
 }
 else
 {
 echo "Not added";
 }
 }
?>




