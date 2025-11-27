<?php
$servername = "localhost";
$username = "root";
$password = "";
$db_name = "cart_system";

$conn = mysqli_connect($servername, $username, $password, $db_name);

if(!$conn){
    die("Can not connect" . mysqli_connect_error());
}


if (isset($_POST['username'])) {
    $username = $_POST['username'];
} else {
    $username = ''; // or handle the absence of the key appropriately
}





if (isset($_POST['email'])) {
    $email = $_POST['email'];
} else {
    $email = ''; // or handle the absence of the key appropriately
}


if (isset($_POST['message'])) {
    $message = $_POST['message'];
} else {
    $message = ''; // or handle the absence of the key appropriately
}





//$user = $_POST["username"];
//$email = $_POST["email"];
//$message = $_POST["message"];

$sql = "INSERT INTO greetings (username, email, message) VALUES ('$username', '$email', '$message')";

if(mysqli_query($conn, $sql)){
    echo ("Data added Successfully");
}
else {
    echo "Something went wrong";
}


?>
 