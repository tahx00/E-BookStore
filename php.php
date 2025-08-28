<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "e-book";

// انشاء اتصال
$conn = mysqli_connect($servername, $username, $password, $dbname);

// تحقق من الاتصال
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully";


// Connect to database
$conn = mysqli_connect("localhost", "username", "password", "database_name");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Escape user inputs for security
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Attempt insert query execution
$sql = "INSERT INTO signup (name, email, password) VALUES ('$name', '$email', '$password')";
if(mysqli_query($conn, $sql)){
    echo "Signup information added successfully.";
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);

<?php

// Connect to database
$conn = mysqli_connect("localhost", "username", "password", "database_name");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Escape user inputs for security
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Attempt insert query execution
$sql = "INSERT INTO  login (email, passwordd) VALUES ('$email', '$passwordd')";
if(mysqli_query($conn, $sql)){
    echo "Login information added successfully.";
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>




?>

