<html>
    <?php
        $trainerId = $_POST['trainerId'];
        $memberId = $_POST['memberId'];

        include '../connection.php';

        //Update the member table to remove the trainerId
        $query = "UPDATE members SET trainer = NULL WHERE memberId = '$memberId'";
        $result = mysqli_query($conn, $query);

        //Update the trainer table to remove 1 from the number of members
        $query = "UPDATE trainer SET members = members - 1 WHERE trainerId = '$trainerId'";
        $result = mysqli_query($conn, $query);
        
        header("location: ../admin.php")
    ?>
</html>