<?php 

$query="DELETE FROM trainer WHERE trainerId = {$_REQUEST['trainerId']}";
$result = mysqli_query($conn,$query);
//Update the members table
$query="UPDATE members SET trainer = NULL WHERE trainer = {$_REQUEST['trainerId']}";
$result = mysqli_query($conn,$query);

?>