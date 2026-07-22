<?php

include "db_config.php";

$hotel_name = $_POST['hotel_name'];
$hotel_address = $_POST['hotel_address'];
$employee_id = $_POST['employee_id'];

$sql = "INSERT INTO hotel (hotel_name, hotel_address, employee_id)
VALUES ('$hotel_name', '$hotel_address', '$employee_id')";

if(mysqli_query($conn, $sql)){
    echo "Hotel Added Successfully";
}else{
    echo "Error: " . mysqli_error($conn);
}

?>