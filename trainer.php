<html>
    <head>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous"
    />
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
    </head>
    <body>
        <?php
        include "connection.php";
        include "navbarTrainer.php";
            
        $query = "SELECT * FROM trainer";
        $result = mysqli_query($conn, $query);

        echo "<center><table border class='table w-75 mt-5'";
        echo "<thead>";
        echo "<th scope='col'>Name</th>";
        echo "<th scope='col'>Description</th>";
        echo "<th scope='col'>Price</th>";
        echo "<th scope='col'>Members</th>";
        echo "<th scope='col'></th>";
        echo "<th scope='col'></th>";
        echo "</thead>";
        
        echo"<tbody>";
        while($row = mysqli_fetch_array($result)){
          ?>
          <tr>
            <td><?php echo $row[1] ?></td>
            <td><?php echo $row[2] ?></td>
            <td><?php echo $row[3] ?></td>
            <td><?php echo $row[4] ?></td>
            <td>
              <!-- //? Edit trainer -->
              <form method="GET" action="workout.php">
              <input type="hidden" name='trainerId' value='<?php echo $row[0]?>'>
              <input class='btn btn-primary' type="submit" name="create" value="Create Workout Plan">
            </form>
            </td >
            <td>
                <form method="GET" action="email.php">
                <input type="hidden" name='trainerId' value='<?php echo $row[0]?>'>
                <input class='btn btn-secondary' type="submit" name="Email" value="Email">
                </form>
            </td >
          </tr>
          <?php
        }
        echo"</tbody>";
        echo "</table> </center>";
        ?>

    </body>
</html>

<!-- Explain to me what this page does
    - This page is the trainer page. It shows all the trainers and their information.- It also has a button to create a workout plan and a button to email the trainer.


-->
