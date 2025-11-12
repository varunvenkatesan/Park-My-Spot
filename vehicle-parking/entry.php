
<?php
	session_start();
	error_reporting(0);
  $con=mysqli_connect("localhost", "root", "", "vehicle-parking-db");
	if (strlen($_SESSION['vpmsaid']==1)) {
	} else {

	if(isset($_POST['submit-vehicle'])) {
		$parkingnumber=mt_rand(10000, 99999);
		$catename=$_POST['catename'];
		$vehcomp=$_POST['vehcomp'];
		$vehreno=$_POST['vehreno'];
		$ownername=$_POST['ownername'];
		$ownercontno=$_POST['ownercontno'];
		$enteringtime=$_POST['enteringtime'];
    $outtime=$_POST['outtime'];
    $price=$_POST['price'];
    $slot=$_POST['slot'];
			
		$query=mysqli_query($con, "INSERT into vehicle_info(ParkingNumber,VehicleCategory,VehicleCompanyname,RegistrationNumber,OwnerName,OwnerContactNumber,InTime	,OutTime,ParkingCharge,slot_number	)
     value('$parkingnumber','$catename','$vehcomp','$vehreno','$ownername','$ownercontno','$enteringtime','$outtime','$price','$slot')");
		if ($query) {

      echo '<script>
      // Display SweetAlert success message
    
       setTimeout(function () { sweetAlert("<b>Verification number ' . $parkingnumber . '");
      }, 400);

      // Redirect to another HTML page after a delay
      setTimeout(function() {
          window.location.href = "otp.php";
      }, 5500); // 2000 milliseconds delay (2 seconds)
    </script>';

    }
    else {
			echo "<script>alert('Something Went Wrong');</script>"; 

		}
  }
   
  ?>

   
   

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  	<title>Park My Spot</title>
  <link rel="icon" type="image/png" href="Top_bar_logo.png" >
  <script src="sweetalert.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.5/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="icon" type="image/png" href="Top_bar_logo.png" >
<script src="https://kit.fontawesome.com/d8cfbe84b9.js" crossorigin="anonymous"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    <!-- External CSS -->

    <link rel="stylesheet" href="vehicle-entry.css" >
    <link rel="stylesheet" href="booking.css">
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
  




    <!------------------------------------------------------------------------------->
    <section class="container">
    
      <header>Vehicle Entry</header>
      <form    method="Post"class="form">
     
        <div class="input-box">
            <label>Vehicle Number</label>
            <input type="text" class="form-control" placeholder="LOL-1869" id="vehreno" name="vehreno" required>
          
         
        </div>

        <div class="column">
        <div class="input-box">
            <label>Vehicle's Company Name</label>
            <input type="text" class="form-control" placeholder="Tesla" id="vehcomp" name="vehcomp" required>
        </div>
        
         

        
 
        <div class="input-box">
        <label>Vehicle Category</label>
										<select class="select-box" name="catename" id="catename" required>
										<option value="0">Select Category</option>
									  <option value="Four Wheeler">Four Wheeler</option>
                    <option value="Three Wheeler">Two Wheeler</option>
                    
										</select>
        </div>			
        </div>
        <div class="column">
           <div class="input-box">
            <label>Owner's Full Name</label>
									<input type="text" class="form-control" placeholder="Enter Here.." id="ownername" name="ownername" required>
           
            </div>
            
           
          <div class="input-box">
                <label>Owner's Contact</label>
                <input type="text" class="form-control" placeholder="Enter Here.." maxlength="10" pattern="[0-9]+" id="ownercontno" name="ownercontno" required>
            </div>
        </div>
        <div class="column">
          <div class="input-box">
            <label  for="entryTime">Entry Time</label>
									<input type="datetime-local" id="entryTime"  class="form-control" onclick=" calculateParkingFee()" name="enteringtime" required>
          </div>
            
          
        <div class="input-box"  id="booking-results">
        <label >Choose your slots</label>
       <input placeholder=" Click here"id="slotNumber" name="slot" data-bs-target="#addModal" readonly style="cursor: pointer;"data-bs-toggle="modal" data-bs-target="#addModal" required/>
           
          </div>
          </div>


          <div class="column">
          <div class="input-box">
          <label for="exitTime">Exit Time</label>
        <input type="datetime-local" id="dateTime" onclick=" calculateParkingFee()"  class="form-control" name="outtime" required>
         
         
          </div>
            
        
       
        <div class="input-box">
        <label for="price">Total Charge </label>
            <input type="number"   class="form-control" id="parkingFee" name="price" readonly required>
        </div>
        </div>
        <div class="column">
      
       <button  type="submit" id="myButton"  class="form " name="submit-vehicle">Submit</button></a>
        <button type="reset"      class="form ">Reset</button>
        
        </div> 
      </form>
    </section>






    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                        <div class="modal-content">
                       
                        <div class="modal-body">
                            <form id="addBookingForm" action="" method="POST">
                            
    
                                <div class="mb-3">
                                    <label for="destinationSearch" class="form-label">Parking Slot</label>
                                    <!-- Search Functionality -->
                                    <div class="searchQuery">
                                        
                                        <div class="sugg">
                                        </div>
                                    </div>
                                </div>
                                <!-- Seats Diagram -->
                                <div class="mb-3">
                                    <table id="seatsDiagram" class="slots">
                                    <tr>
                                        <td class="box" id="slot1" onclick="toggleSlot('slot1')" data-name="1">1</td>
                                        <td  class="box" id="slot2" onclick="toggleSlot('slot2')" data-name="2">2</td>
                                        <td class="box" id="slot3" onclick="toggleSlot('slot3')" data-name="3">3</td>
                                        <td class="box" id="slot4" onclick="toggleSlot('slot4')" data-name="4">4</td>
                                        <td class="box" id="slot5" onclick="toggleSlot('slot5')" data-name="5">5</td>
                                        <td  class="box" id="slot6" onclick="toggleSlot('slot6')" data-name="6">6</td>
                                        <td class="box" id="slot7" onclick="toggleSlot('slot7')" data-name="7">7</td>
                                        <td class="box" id="slot8" onclick="toggleSlot('slot8')" data-name="8">8</td>
                                        <td class="box" id="slot9" onclick="toggleSlot('slot9')" data-name="9">9</td>
                                        <td class="box" id="slot10" onclick="toggleSlot('slot10')" data-name="10">10</td>
                                    </tr>
                                    <tr>
                                        <td class="box" id="slot11" onclick="toggleSlot('slot11')" data-name="11">11</td>
                                        <td class="box" id="slot12" onclick="toggleSlot('slot12')" data-name="12">12</td>
                                        <td class="box" id="slot13" onclick="toggleSlot('slot13')" data-name="13">13</td>

                                        <td class="box" id="slot14" onclick="toggleSlot('slot14')" data-name="14">14</td>
                                        <td class="box" id="slot15" onclick="toggleSlot('slot15')" data-name="15">15</td>
                                        <td class="box" id="slot16" onclick="toggleSlot('slot16')" data-name="16">16</td>
                                        <td class="box" id="slot17" onclick="toggleSlot('slot17')" data-name="17">17</td>
                                        <td class="box" id="slot18" onclick="toggleSlot('slot18')" data-name="18">18</td>
                                        <td class="box" id="slot19" onclick="toggleSlot('slot19')" data-name="19">19</td>
                                        <td class="box" id="slot20" onclick="toggleSlot('slot20')" data-name="20">20</td>
                                    </tr>
                                    <tr>
                                            <td class="space">&nbsp;</td>
                                            <td class="space">&nbsp;</td>
                                            <td class="space">&nbsp;</td>
                                            <td class="space">&nbsp;</td>
                                            <td class="space">&nbsp;</td>
                                            <td class="space">&nbsp;</td>
                                            <td class="space">&nbsp;</td>
                                            <td class="space">&nbsp;</td>
                                            <td class="space">&nbsp;</td>
                                            <td class="space">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td class="box" id="slot21" onclick="toggleSlot('slot21')" data-name="21">21</td>
                                        <td class="box" id="slot22" onclick="toggleSlot('slot22')" data-name="22">22</td>
                                        <td class="box" id="slot23" onclick="toggleSlot('slot23')" data-name="23">23</td>
                                        <td class="box" id="slot24" onclick="toggleSlot('slot24')" data-name="24">24</td>
                                        <td class="box" id="slot25" onclick="toggleSlot('slot25')" data-name="25">25</td>
                                        <td class="box" id="slot26" onclick="toggleSlot('slot26')" data-name="26">26</td>
                                        <td class="box" id="slot27" onclick="toggleSlot('slot27')" data-name="27">27</td>
                                        <td class="space">&nbsp;</td>
                                        <td class="box" id="slot28" onclick="toggleSlot('slot28')" data-name="28">28</td>
                                        <td class="box" id="slot29" onclick="toggleSlot('slot29')" data-name="29">29</td>
                                    </tr>
                                    <tr>
                                        <td class="box" id="slot30" onclick="toggleSlot('slot30')" data-name="30">30</td>
                                        <td class="box" id="slot31" onclick="toggleSlot('slot31')" data-name="31">31</td>
                                        <td class="box" id="slot32" onclick="toggleSlot('slot32')" data-name="32">32</td>
                                        <td class="box" id="slot33" onclick="toggleSlot('slot33')" data-name="33">33</td>
                                        <td class="box" id="slot34" onclick="toggleSlot('slot34')" data-name="34">34</td>

                                        <td class="box" id="slot35" onclick="toggleSlot('slot35')" data-name="35">35</td>
                                        <td class="box" id="slot36" onclick="toggleSlot('slot36')" data-name="36">36</td>
                                        <td class="space">&nbsp;</td>
                                        <td class="box" id="slot37" onclick="toggleSlot('slot37')"data-name="37">37</td>
                                        <td class="box" id="slot38" onclick="toggleSlot('slot38')" data-name="38">38</td>
                                        </tr>

                                        <tr>
                                        <td class="box" id="slot39" onclick="toggleSlot('slot39')" data-name="39">39</td>
                                        <td class="box" id="slot40" onclick="toggleSlot('slot40')" data-name="40">40</td>
                                        <td class="box" id="slot41" onclick="toggleSlot('slot41')" data-name="41">41</td>
                                        <td class="box" id="slot42" onclick="toggleSlot('slot42')" data-name="42">42</td>
                                        <td class="box" id="slot43" onclick="toggleSlot('slot43')" data-name="43">43</td>
                                        <td class="box" id="slot44" onclick="toggleSlot('slot44')" data-name="45">44</td>
                                        <td class="box" id="slot45" onclick="toggleSlot('slot45')" data-name="45">45</td>
                                        <td class="space">&nbsp;</td>
                                        <td class="box" id="slot46" onclick="toggleSlot('slot46')" data-name="46">46</td>
                                        <td class="box" id="slot47" onclick="toggleSlot('slot47')" data-name="47">47</td>
                                        <td class="space">&nbsp;</td>
                                        <td class="box" id="slot48" onclick="toggleSlot('slot48')" data-name="48">48</td>
                                        <td class="box" id="slot49" onclick="toggleSlot('slot49')" data-name="49">49</td>
                                        <td class="box" id="slot50" onclick="toggleSlot('slot50')" data-name="50">50</td>
                                        <td class="box" id="slot51" onclick="toggleSlot('slot51')" data-name="51">51</td>
                                        <td class="box" id="slot52" onclick="toggleSlot('slot52')" data-name="52">52</td>
                                        <td class="box" id="slot53" onclick="toggleSlot('slot53')" data-name="53">53</td>
                                        <td class="box" id="slot54" onclick="toggleSlot('slot54')" data-name="54">54</td>
                                        <td class="space">&nbsp;</td>
                                        <td class="box" id="slot55" onclick="toggleSlot('slot55')" data-name="55">55</td>
                                        <td class="box" id="slot56" onclick="toggleSlot('slot56')" data-name="56">56</td>
                                        
                                        
                                        </tr>
                                    </table>
                                </div>
                               
                                   
                                    
                                
                              
                            </form>
                        </div>
                        <div class="modal-footer">
                            <!-- Add Anything -->
                        </div>
                        </div>
                    </div>
            </div>
            <!-- Delete Modal -->
     
        <!-- Option 1: Bootstrap Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
  

        <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                        <div class="modal-content">
                       
                        <div class="modal-body">
                        <div class="input-box">
                <label>Owner's Contact</label>
                <input type="text" class="form-control" placeholder="Enter Here.."   value="<?php '. $parkingnumber . ' ?>"  readonly required>
            </div>

         <div class="modal-footer">
   
        <script>
      function toggleSlot(slotId) {
        var slot = document.getElementById(slotId);
        if (slot.style.backgroundColor === 'red') {
            slot.style.backgroundColor = 'white';
        } else {
            slot.style.backgroundColor = 'red';
        }
        updateSelectedSlot(slotId);
    }

    // Function to update the selected slot input field
    function updateSelectedSlot(slotId) {
        document.getElementById('slotNumber').value = slotId;
    }

    // Check if a slot was previously selected and restore its state
    window.onload = function() {
        for (var i = 1; i <= 56; i++) {
            var slotId = 'slot' + i;
            var expirationTime = localStorage.getItem(slotId);
            if (expirationTime && parseInt(expirationTime) > new Date().getTime()) {
                document.getElementById(slotId).style.backgroundColor = 'red';
            }
        }
    };

    // Listen for changes in date and time input
    document.getElementById('dateTime').addEventListener('change', function() {
        var selectedDateTime = new Date(this.value).getTime();
        var currentDateTime = new Date().getTime();
        if (selectedDateTime < currentDateTime) {
            alert('Please select a future date and time.');
            this.value = ''; // Clear the input
        } else {
            // Save the selected slot to local storage with expiration time
            var expirationTime = selectedDateTime;
            var slotId = document.getElementById('slotNumber').value;
            localStorage.setItem(slotId, expirationTime);
        }
    });



      function calculateParkingFee() {
          var entryTime = document.getElementById("entryTime").value;
          var exitTime = document.getElementById("dateTime").value;
      
          // Convert entry and exit times to JavaScript Date objects
          var entryDate = new Date(entryTime);
          var exitDate = new Date(exitTime);
      
          // Calculate duration in milliseconds
          var durationMs = exitDate - entryDate;
      
          // Convert duration to hours
          var durationHours = durationMs / (1000 * 60 * 60);
      
          // Example: $5 per hour
          var hourlyRate = 5;
          
          // Calculate parking fee
          var parkingFee = durationHours * hourlyRate;
      
          // Display parking fee in the input box
          document.getElementById("parkingFee").value = parkingFee.toFixed( 2);
      }
      
      





   </script>
   <!-- jquery cdn -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<!-- mdb js cdn -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.5.14/js/mdb.min.js"></script>
<!-- bootstrap js cdn -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
<!-- sweetalert js cdn -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/sweetalert2@7.28.11/dist/sweetalert2.min.js"></script>


   
      </body>
      </html>
      
  </body>
</html>
<?php }  ?>
