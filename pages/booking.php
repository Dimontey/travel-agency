<?php
include 'db.php';

if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $tour = $_POST['tour'];

   $sql = "INSERT INTO bookings(name, tour)
           VALUES('$name', '$tour')";

   mysqli_query($conn, $sql);
}
?>