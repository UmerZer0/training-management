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
    <?php include "navbarAdmin.php";?>
    <form method="post" action="admin.php" class="container mt-5 w-50">
      <h1 class="display-5">Add Trainer</h1>
      <div class="mb-3">
        <label for="Name" class="form-label">Name</label>
        <input name="name" type="text" class="form-control" />
      </div>
      <div class="mb-3">
        <label for="Description" class="form-label">Description</label>
        <input name="description" type="text" class="form-control" />
      </div>
      <div class="mb-3">
        <label for="Price" class="form-label">Price</label>
        <input name="price" type="number" class="form-control" />
      </div>

      <input name="insert" class="btn btn-primary" type="submit" value="Add" />
    </form>
  </body>
</html>

<!-- Explain what this document does!!

This document is used to add a new trainer to the database. It takes in the name, description and price of the trainer and inserts it into the database. It then redirects the user to the admin page.

-->



