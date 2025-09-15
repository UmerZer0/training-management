<html>
    <?php
        $trainerId = $_POST['trainerId'];
        $memberId = $_POST['memberId'];

        include '../connection.php';

        //Update the member table to add the trainerId
        $query = "UPDATE members SET trainer = '$trainerId' WHERE memberId = '$memberId'";
        $result = mysqli_query($conn, $query);
        // mysqli_free_result($result);

        //Update the trainer table add 1 to the number of members
        $query = "UPDATE trainer SET members = members + 1 WHERE trainerId = '$trainerId'";
        $result = mysqli_query($conn, $query);
        // mysqli_free_result($result);
        
        header("location: ../admin.php")

    ?>
</html>