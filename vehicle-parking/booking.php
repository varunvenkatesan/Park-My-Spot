
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  	<title>Park My Spot</title>
  <link rel="icon" type="image/png" href="Top_bar_logo.png" >
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
 <meta content="" name="keywords">
 <meta content="" name="description">

 <!-- Favicon -->
 <link href="img/favicon.ico" rel="icon">

 <!-- Google Web Fonts -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&family=Pacifico&display=swap" rel="stylesheet">



 <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"/>


 <style>
    
    *{
    padding:0;
    margin:0;  
    list-style: none;
    font-family: "Poppins", sans-serif;
  
  
  }
  body{
    background-image: url('parking1.jpg');
    background-attachment: fixed;
  background-size:cover ;
  height: 100vh;
  

  }
  
  
  
  .logo{
  
    width: 80px;
    border-radius: 50%;
    position:absolute;
     top: 10px;
     left: 20px;
     cursor: pointer;
  }
  .head2 .ln{
    position: absolute;
    margin: 0;
    padding: 0;
    top: 20px;
    left: 110px;
    width: 130px;
    cursor: pointer;
  
  }
  
  
  
  .head2{
    
    justify-content: space-between;
  }
  .head2 ul{
    
    display: flex;
   
    position:absolute;
    top: 10px;
    right: 40px;
    
  
  }
  .head2 li{
   text-decoration: none;
   list-style: none;
   padding: 10px;
  }
  .a{
  position: relative;
  font-weight: 500;
  color: #fffcfc;
  text-decoration: none;
  transition: .5s;
  font-size: 20px;
  
  }
  .head2 .a:hover{
 
    color: white;
  }
  
  .head2 .a span {
    position: absolute;
  top: 0;
  
  left: 0;
  
  width: 100%;
  
  height: 100%;
  
  z-index: 1;
  
  border-bottom: 2px solid rgb(246, 71, 23);
  
  border-radius: 15px;
  
  transform: scale(0) translate Y(50px);
  
  opacity: 0;
  
  transition: .5s;
  
  }
  .head2 a:hover span{
  
    transform: scale(1) translate Y(0);
  
    opacity: 1;
    
    }.si {
      
      background-color: #f33e16;
      border-radius:10px ;
      cursor: pointer;
     
    }
    .si a{
      text-decoration: none;
      color: white;
      font-size: 20px;
    
    
    
    }
  
  .si:hover {
    color: white;
    background-color: #ed5e2b;
  
    
  }
  .h1{
    position: absolute;
    top: 150px;
    left:200px;
   
  }
  .vd{
    width: 100%;
  }



  .color{
  background-color: #ed5f2bf0;
  position: relative;

  margin-top:10px ;
  max-width: 600px;
  min-height: 200px;
  border-radius: 30px 30px 10px 10px;
 
}
  .container{
  
 margin-top: 100px;

    background-color: #ed5e2b;
    position: relative;
   top: 30px;
  left: 30%;
  
  max-width: 580px;
  min-height: 690px;
  width: 100%;
  background: #fff;
  padding: 23px;
  border-radius: 30px;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
  }
.slot{
  position:absolute;
top: 100px;
  right: 260px;
  font-size: 50px;
  font-weight:800 ;
  
}

.vslot{
  position:absolute;
top: 175px;
  right: 260px;
  font-size: 40px;
  color: #fff;
}
.on{
  position:absolute;
  
  top: 43%;
  left: 50px;
  font-size: 20px;
}
.von{
  position: absolute;
  top: 50%;
  left: 55px;
  font-size: 20px;
}

.vn{
  position: absolute;
  top: 43%;
  left: 35%;
  font-size: 20px;
}
.vvn{
  position: absolute;
  top: 50%;
  left: 39%;
  font-size: 20px;

}
.vcn{
  position: absolute;
  top: 43%;
  right: 10%;
  font-size: 20px;
}
.vvcn{
  position: absolute;
  top: 50%;
  right:20%;
  font-size: 20px;
}

.ent{
  position: absolute;
  top: 76%;
  
 left: 10%;
  font-size: 20px;
 
}
.vent{
  position:absolute;
  top: 80%;
  left: 7%;
  font-size: 20px;
}
.ext{
  position: absolute;
  top: 76%;
   right: 10%;
   font-size: 20px;

}
.vext{
  position:absolute;
  top: 80%;
  right: 7%;
  font-size: 20px;
}


.vc{
  position: absolute;
  top: 60%;
  left: 7%;
  font-size: 20px;
}
.vvc{
  position: absolute;
  top: 70%;
 left:10%;
  font-size: 20px;
}

.oc {
  position: absolute;
  top: 60%;
  right:40%;
  font-size: 20px;
}
.voc {
  position: absolute;
  top: 70%;
   right: 44%;
   font-size: 20px;
}
.pn{
  position: absolute;
  top: 60%;
  right: 10%;
  font-size: 20px;
}
.vpn{
  position: absolute;
  top: 70%;
  left: 75%;
  font-size: 20px;
}
.pc{

position: absolute;
top: 85%;
left: 37%;
font-size: 20px;
}
.vpc{
position: absolute;
top: 90%;
right: 45%;
font-size: 25px;
color: #f33e16;
font-weight:600 ;
}

.btn-info{
color: #f33e16;
border-radius: 10px;
  position: absolute;
top: 85%;
left:95% ;
font-size: 0px;
background-color: #fff;

text-decoration: none;

}


</style>
</head>
<body>


<div class="head1">
      
      <div class="head2">  
  
        <a href=""><img class="logo" src="images/logo(1).jpeg"></a>
        <a href=""><img class="ln"src="images/logo name.png" alt=""></a>
         <ul>
          <li> <a href="index.php" class="a">Home<span></span></a></li>
             <li> <a href="slot.html" class="a">Choose your slots<span></span></a></li>
             <li><a href="entry.php" class="a">Vehicle entry<span></span></a></li>
             <li><a href="otp.php" class="a">Booking details<span></span></a></li>
             <li><a href="feedback.php" class="a">Rate Us<span></span></a></li>
             <li class="si"><a href="logout.php">Logout</a></li>
         </ul>
         </div>
     </div>
  


   <div class="container">
  
       <div class="table-wrapper" id="empty">
           <div class="table-title">
               <div class="row">
                   <div class="col-sm-4">
                       <h2>Slot Booking Details</b></h2>
                   </div>
                   <div class="color">
                   <div class="col-sm-8">					
                       <a href="#" onclick="window.print()" class="btn btn-info"><i class="material-icons">&#xE24D;</i> <span>Print</span></a>
                   </div>
               </div>
               </div>
          
           <table class="table ">
          </div>
               <thead>
                   <tr>
                 
                    <th class="pn">Parking Number</th>
                    <th class="vc">Vehicle Category</th>
            
                    <th class="vcn">Vehicle Company</th>
                    <th class="vn">Vehicle Number</th>
                    <th class="on">Owner Name</th>
                    <th class="oc">Owner Contact </th>
                    <th class="ent">Entry Time</th>
                    <th class="ext">Exit time</th>
                     <th class="pc">Parking Charge</th>
                    <th class="slot">Slot</th>
                  </tr>						
                   </tr>
                  </div>
               </thead>
               <tbody>




<?php

$con=mysqli_connect("localhost", "root", "", "vehicle-parking-db");
$sdata=$_POST['searchdata'];
$query=mysqli_query($con,"select * from vehicle_info where ParkingNumber like '%$sdata%' || OwnerContactNumber like '%$sdata%'");
$cnt=1;
while($result=mysqli_fetch_array($query)){
?>

                  <tr>
                    
                    <td class="vpn"><?php echo $result['ParkingNumber']?></td>
                    <td class="vvc"><?php echo $result['VehicleCategory']?></td>
                    <td class="vvcn"><?php echo $result['VehicleCompanyname']?></td>
                   <td  class="vvn"><?php echo $result['RegistrationNumber']?></td>
                   <td class="von"><?php echo $result['OwnerName']?></td>
                    <td class="voc"><?php echo $result['OwnerContactNumber']?></td>
                    <td class="vent"><?php echo $result['InTime']?></td>
                    <td class="vext"><?php echo $result['OutTime']?></td>
                    <td class="vpc"><?php echo $result['ParkingCharge']?></td>
                    <td class="vslot"><?php echo $result['slot_number']?></td>
                    <th>
     
 </th>
                  </tr>
         <?php $cnt++;} ?>
             
                  </tbody>
   
                  </table>
        </div>
    </div> 
</div>
</body>
</html>
