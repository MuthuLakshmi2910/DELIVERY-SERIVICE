<?php
$e=$_POST['name'];
$m=$_POST['mobile'];
$f=$_POST['start'];
$t=$_POST['end'];
$d=$_POST['date'];
header("location:end.html");
$servername="localhost";
$username='root';
$password='';
$database='courier';
$c=mysqli_connect($servername,$username,$password,$database);

if($c){
    echo"connected successfully","<br>";
}
else{
    echo"coudn't connect";
}


// $sql="CREATE DATABASE courier";
// if ($c->query($sql)==TRUE){
//     echo"Database created succesfully";
// }
// else{
//     echo"error creating database";
// }

// $sql="CREATE TABLE booking(name varchar(20),mobile int(10),start int(10),end int(10),date varchar(30))";
// if ($c->query($sql)==TRUE){
//         echo"Table created succesfully";
//     }
//     else{
//         echo"error creating table";
//     }
    $sql='INSERT INTO booking (name,mobile,start,end,date)VALUES('. '"' .$e. '","' .$m. '","' .$f. '","' .$t.   '","' .$d. '")';
if ($c->query($sql)==TRUE){
            echo"value inserted succesfully";
        }
        else{
            echo"error inserting table";
        }
mysqli_close($c);
?>