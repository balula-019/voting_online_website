<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "student_login";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully <br>";



/*$sql = "INSERT INTO student (firstname, lastname, age)
VALUES ('Jack', 'Denis', '30')";



if (mysqli_query($conn, $sql)) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}*/
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting Website</title>
    <link rel="stylesheet" href="yuzo.css">
</head>
<body>
    <nav>
        <div class="logo">
            <!-- <video controls  autoplay src="afghanistan16k-20240402-0001.mp4" width="59px" height="59px" style="border-radius: 30px"></video> -->
        </div>
        <div class="links">
            <a href="voting website.php" style="border: 3px solid orange;">Login</a>
            <a href="kujisajili.php" style="border: 3px solid orange;">Sign Up</a>
        </div>
    </nav>
    <div class="login_card">
        <button style="margin: 0 10px 0 10px;padding: 10px 200px 14px 200px;font-size: 2.3rem;white-space: nowrap;background: blue;">Voters Login</button>
        <div class="login_header">
            <p></p>
        <label for="voterID" style="margin: 10px 0px ;"><h2 style="margin: 0px 0px 0px -280px ;">Enter Your voterID</h2></label>
        <input type="text" id="voterID" placeholder="Your ID" style="margin: 20px 0px;padding: 13px 170px 13px 170px;object-fit: cocer;"><br>
        <button style="padding: 9px 57px 9px 57px;margin: 10px 0px 0px -290px;font-size: larger;font-weight: 300;background-color: blue;font-weight: 600;"><a href="register.php" style="text-decoration: none;"> <span style="color: white;">Proceed</span></a></button>
        <br><br>
        <p style="font-size: 1.3rem;font-family: 'Times New Roman', Times, serif;text-align: left;margin-left: 58px;margin-top: 10px;">You dont have <span style="color: blue;">id number</span> ? <br><br><a href="kujisajili.php" style="text-decoration: underline;color: blue;">Register now</a></p>

     </div>
        <!-- <div class="login_header">
            <div class="login_body">
                <label for="voterID">Enter Your ID:</label>
                <input type="text" id="voterID" Placeholder="Your ID">
                <button class="login_button">Proceed</button>
            </div>
        </div> -->
    </div>
  <!-- <h1 >VOTERS LOGIN</h1>   -->
<!--
   <div class="button">
    <button style="justify-content: center;align-items: center;  margin: 4% 30%;flex-wrap: nowrap;width: 50%;padding: 40px;background-color: blue;font-size: 1.5rem;font-weight: 800;">VOTERS LOGIN</button>
</div> -->
<!-- <div class="box">
    <div class="button">
        <button style="justify-content: center;align-items: center;  margin: 4% 30%;flex-wrap: nowrap;width: 50%;padding: 40px;background-color: blue;font-size: 1.5rem;font-weight: 800;">VOTERS LOGIN</button>
    </div> 
    <div class="menu_info">
        <h1></h1>
    </div>
    
</div> -->
    
    <!-- <button>VOTERS LOGIN</button> -->
  <!-- </div>  -->
   <p></p><br><br><br><br><br>
  <div id="footer" >
    <div>
      <h5>Copyright &copy;2025 | <a href="">Design by Yudhassif</a></h5>
    </div>
    <div id="top">
      <a href="#hero"><i class= "fa fa-chevron-circle-up"></i></a>
    </div>
  </div>
 </body>
</html>