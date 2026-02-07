<?php
$FirstName = $_POST['FirstName'];
$LastName = $_POST['LastName']; 
$NickName = $_POST['NickName'];
$PhoneNumber = $_POST['PhoneNumber'];

//เชื่อมต่อฐานข้อมูล
$conn = new mysqli("localhost", "root", "", "thing");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}else {
   $stmt = $conn->prepare("INSERT INTO registration (FirstName, LastName, NickName, PhoneNumber) VALUES (?, ?, ?, ?)");
   $stmt->bind_param("ssss", $FirstName, $LastName, $NickName, $PhoneNumber);
   $stmt->execute();                
   echo "New record created successfully";
   $stmt->close();  
   $conn->close();
}   
