<!-- //Expla -->
<html>
  <head>
    <title></title>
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
    include "navbarAdmin.php";
    if (isset($_POST['insert'])){
      $name = $_POST['name'];
      $description = $_POST['description'];
      $price = $_POST['price'];
      $member = 0;
      $query = "INSERT INTO trainer(name, description, price, members) VALUES ('$name','$description','$price','$member')";
      mysqli_query($conn, $query);
    }
    if(isset($_POST['delete'])){
    include "Queries/deleteQuery.php";
    }

    
    $query = "SELECT * FROM trainer";
    $result = mysqli_query($conn, $query);
    
    echo "<center><table border class='table w-75 mt-5'";
    echo "<thead>";
    echo "<th scope='col'>Name</th>";
    echo "<th scope='col'>Description</th>";
    echo "<th scope='col'>Price</th>";
    echo "<th scope='col'>Members</th>";
    echo "<th scope='col'>Add/Remove</th>";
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
          <!-- //? Opens member page -->
          <form method="get" action="members.php">
          <input type="hidden" name='id' value='<?php echo $row[0]?>'>
          <input type="hidden" name='name' value='<?php echo $row[1]?>'>  
          <input class='btn btn-primary' type="submit" name="edit" value="Members">
        </form>

        <td>
          <!-- //? Edit trainer -->
          <form method="post" action="editTrainer.php">
          <input type="hidden" name='trainerId' value='<?php echo $row[0]?>'>
          <input type="hidden" name='name' value='<?php echo $row[1]?>'>
          <input type="hidden" name='description' value='<?php echo $row[2]?>'>
          <input type="hidden" name='price' value='<?php echo $row[3]?>'>
          <input type="hidden" name='member' value='<?php echo $row[4]?>'>
          <input class='btn btn-success' type="submit" name="edit" value="Edit">
        </form>
      </td>
        <td>
          <!-- //? Delete Trainer -->
          <form method="post">
          <input type="hidden" name='trainerId' value='<?php echo $row[0]?>'>
          <input class='btn btn-danger' type="submit" name="delete" value="Delete">
        </form>
      </td>
      </tr>
      <?php
    }
    echo"</tbody>";
    echo "</table> </center>";
      ?>
      
  </body>
</html>
<!-- Explain what this page does!!
  - This page is the admin page. It shows all the trainers and their information. It also has a button to add a new trainer.
  - It also has a button to edit the trainer and a button to delete the trainer.
  - It also has a button to see the members of the trainer.
-->

