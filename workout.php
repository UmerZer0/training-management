<?php
    $trainerId = $_GET["trainerId"];
    include "connection.php";
    include "navbarTrainer.php";
    $query1 = "SELECT * FROM equipment";
    $query2 = "SELECT * FROM members WHERE trainer = $trainerId";
?>
<form method="POST" action='Queries/addWorkout.php' class = "container mt-5 w-50">
    <h1 class="display-5">
      Make a Workout Plan
      </h1>
    <div class="mb-3">
      <label for="Name" class="form-label">Name</label>
      <input name="name" type="text" class="form-control">
    </div>
    <div class="mb-3">
      <label for="Description" class="form-label">Description</label>
      <input name="description" type="text" class="form-control">
    </div>
    <div class="mb-3">
      <label for="Equipment" class="form-label">Equipment</label>
      <select required name="equipment">
        <?php
          $result1 = mysqli_query($conn, $query1);
          while($row = mysqli_fetch_array($result1)){
            echo '<option value = "'. $row[0] .'">'. $row[1] .'</option>';
          }
        ?>
      </select>  
    </div>
    <div class="mb-3">
      <label for="Member" class="form-label">Member</label>
      <select required name="member">
        <?php
          $result2 = mysqli_query($conn, $query2);
          while($row = mysqli_fetch_array($result2)){
            echo '<option value = "'. $row[0] .'">'. $row[1] .'</option>';
          }
        ?>
      </select>
    </div>
    <input name="update" class = "btn btn-primary" type="submit" value="Create" />
    <input name="trainerId" type="hidden" value="<?php echo $trainerId; ?>" />
  </form>

  <!-- What does this page do in a paragraph format
  This page allows the trainer to create a workout plan for a member. The trainer adds a name and description for the workout plan. The trainer can then submit the workout plan. The workout plan will be added to the database. The trainer will be redirected to the trainer page
  -->