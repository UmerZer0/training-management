<html>
    <?php
        $name = $_POST['name'];
        $description = $_POST['description'];
        $equipment = $_POST['equipment'];
        $member = $_POST['member'];
        $trainer = $_POST['trainerId'];

        include "../connection.php";
        $query = "INSERT INTO workout (name, description, equipment, member, trainer) VALUES ('$name', '$description', '$equipment', '$member', '$trainer')";
        $result = mysqli_query($conn, $query);
        if($result){
            echo "Workout added successfully";
        }else{
            echo "Error: " . $query . "<br>" . mysqli_error($conn);
        }
        header("location: ../trainer.php");
    ?>
</html>