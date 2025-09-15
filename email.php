<?php
    $trainerId = $_GET["trainerId"];
    include "connection.php";
    include "navbarTrainer.php";
    
    $query1 = "SELECT * FROM members WHERE trainer = $trainerId";
    $query2 = "SELECT * FROM workout WHERE trainer = $trainerId";
?>
<form method="post" action='form.php' class = "container mt-5 w-50">
    <h1 class="display-5">
      Email Workout
      </h1>
    <div class="mb-3">
      <label for="Receiver" class="form-label">Receiver</label>
      <select required name="receiver">
        <?php
          $result1 = mysqli_query($conn, $query1);
          while($row = mysqli_fetch_array($result1)){
            echo '<option value = "'. $row[0] .'">'. $row[1] .'</option>';
          }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label for="Workout" class="form-label">Workout</label>
      <select required name="workout">
        <?php
          $result2 = mysqli_query($conn, $query2);
          while($row = mysqli_fetch_array($result2)){
            echo '<option value = "'. $row[0] .'">'. $row[1] .'</option>';
          }
        ?>
      </select>
    </div>
    <input name="send" class = "btn btn-primary" type="submit" value="Send" />
  </form>

<!-- Explain to me what this page does

This page is used to send an email to the member with a workout. A list of trainer's workouts and their members are displayed in a dropdown menu. The user selects the member and the workout they want to send. The form is then submitted to form.php where the email is crafted. -->

-->