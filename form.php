<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $receiver = $_POST['receiver'];
        $workout = $_POST['workout'];
        include "connection.php";
        include "navbarTrainer.php";

        $query1 = "SELECT * FROM members WHERE memberId = '$receiver'";
        $result1 = mysqli_query($conn, $query1);

        while($row = mysqli_fetch_array($result1)){
            $receiverName = $row['name'];
            $receiverMail = $row['email'];
        }

        $query2 = "SELECT * FROM workout WHERE workoutId = '$workout'";
        $result2 = mysqli_query($conn, $query2);
        
        while($row = mysqli_fetch_array($result2)){
            $workout = $row['name'];
            $description = $row['description'];
        }
        $message = 'Hello '. $receiverName .', This is your workout '. $workout .
          "\n"  . 'Instructions: '. $description
        ;
    ?>
    <form class = "container w-50 mt-5"action="Mailer/mail.php" method="POST">
        <h1 class = "display-5">
            Send Email
        </h1>
        <div class="form-group"><input class = "form-control" type="text" name="reciverMail" placeholder="Reciver Mail" value = "<?php echo $receiverName ?>"></div>
        </br>
        <div class="form-group"><input class = "form-control" type="text" name="reciverName" placeholder="Reciver Name" value = "<?php echo $receiverMail ?>"></div>
        </br>
        <div class="form-group"><textarea class = "form-control" name="message"><?php echo $message ?></textarea></div>
        </br>
        <button class = "btn btn-primary" type="submit" name="submit" value="submit">Submit</button>    
    </form>
</body>
</html>

<!-- Explain to me what this page does

I have a form that sends an email to the user with the workout that the trainer has assigned to him




-->

