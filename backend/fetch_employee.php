<?php

include "db_config.php";

$sql = "SELECT * FROM employee";

$result = mysqli_query($conn, $sql);

$employees = array();

while($row = mysqli_fetch_assoc($result)){
    $employees[] = $row;
}

echo json_encode($employees);

?>