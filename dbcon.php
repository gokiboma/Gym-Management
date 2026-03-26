<?php
$con = mysqli_connect("localhost","root","","gymnsb");

if(!$con){
    die("<div style='text-align:center;padding:40px;font-family:sans-serif;color:#e74c3c;'><h2>Database Connection Failed</h2><p>Please make sure MySQL is running in XAMPP.</p><p style='color:#888;font-size:13px;'>" . mysqli_connect_error() . "</p></div>");
}
?>