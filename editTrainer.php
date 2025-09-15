<html>
  <head>
    <title>Edit Trainer</title>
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

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $trainerId = $_POST['trainerId'];
    $query = "UPDATE `trainer` SET `name`='$name',`description`='$description',`price`='$price' WHERE `trainerId`= '$trainerId'";
    mysqli_query($conn, $query);
    header("Location: admin.php");
}
?>
<form method="post" class = "container mt-5 w-50">
  <h1 class="display-5">
    Edit Trainer
    </h1>
  <div class="mb-3">
    <label for="Name" class="form-label">Name</label>
    <input name="name" type="text" value = "<?php echo $_POST['name']; ?>" class="form-control">
  </div>
  <div class="mb-3">
    <label for="Description" class="form-label">Description</label>
    <input name="description" type="text" value = "<?php echo $_POST['description']; ?>" class="form-control">
  </div>
  <div class="mb-3">
    <label for="Price" class="form-label">Price</label>
    <input name="price" type="number" value = "<?php echo $_POST['price']; ?>" class="form-control">
  </div>
  <input name="update" class = "btn btn-primary" type="submit" value="Edit" />
  <input name="trainerId" type="hidden" value="<?php echo $_POST['trainerId']; ?>" />
</form>
<body>
</html>

<!-- Explain what this page does?
This page is used to edit the trainer details. It is accessed from the admin page.


-->
