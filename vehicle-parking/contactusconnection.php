        
    <?php
    if(!isset($_POST['submit']))
    {
     $name=$_POST['name'];
     $email=$_POST['email'];
     $message=$_POST['message'];
       $con=mysqli_connect("localhost","root","","vehicle-parking-db");
    $sql= ("INSERT INTO contactus(name,email,message)VALUES(' $name',' $email',' $message')");
    $result=mysqli_query($con,$sql);
    if($result)
    {
      echo "<script type='text/javascript'>alert('send successfully ');</script>"; 
      echo "<script type='text/javascript'> document.location = 'contactus.php'; </script>";
    }
    else
    {
      echo "<script>alert('not added');</script>"; 
    }
    }
   ?>