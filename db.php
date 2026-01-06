<?php 
$server= "localhost";
$username = "root";
$password = "";
$dbname = "library_db";
$conn = new mysqli($server, $username, $password, $dbname);

if($conn->connect_error){
    echo "Oops! : {$conn->connect_error}";

}
else{
    //


    


}


?>