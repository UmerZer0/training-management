<html>
    <head>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous"
    />
    
    <script type="text/javascript" src="Scripts/jquery-2.1.1.min.js"></script>
    <script type="text/javascript" src="Scripts/bootstrap.min.js"></script>

    </head>
    <body>
    <?php
        include "navbarTrainer.php";
        $trainerId = $_GET['id'];
        $trainerName = $_GET['name'];
        
        include "connection.php";
        $query = "SELECT * FROM members";
        $result = mysqli_query($conn, $query);

        if (!$result) {
            die("Database query failed.");
        }
        else{
            echo "<div class = 'container w-50'>";
            echo "<table border class='table'>";
            echo "<h1 class='display-5 my-4'>Members of $trainerName</h1>";
            echo "<tr><th>Name</th><th>Email</th><th></th></tr>";

            $remainingIds = array();
            $remainingNames = array();
            while ($row = mysqli_fetch_array($result)) {
                if ($row["trainer"] == $trainerId) {
                    echo "<tr>";
                    echo "<td>" . $row["name"] . "</td>";
                    echo "<td>" . $row["email"] . "</td>";
                    echo '<td>
                        <form action="Queries/removeMember.php" method="post">
                            <input type="hidden" name="trainerId" value="'. $trainerId .'">
                            <input type="hidden" name="memberId" value="'. $row[0] .'">
                            <input class="btn-danger btn" type="submit" value="Remove">
                        </form>
                    </td>';
                    echo "</tr>";
                }
                else if($row["trainer"] == NULL){
                    array_push($remainingIds, $row["memberId"]);
                    array_push($remainingNames, $row["name"]);
                }
            }
            echo "</table>";
            mysqli_free_result($result);

            $query = "SELECT members FROM trainer WHERE trainerId = $trainerId";
            $result = mysqli_query($conn, $query);
            $members = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $members = $row["members"];
            }
            mysqli_free_result($result);
            
            // if trainer has less than 5 members show an add members button
            if ($members < 5) {
                echo '
                <div class="dropdown">
                <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                  Add Member
                </button>
                <ul class="dropdown-menu border-0" aria-labelledby="dropdownMenuButton1">';
                for ($i = 0; $i < count($remainingIds); $i++) {
                    echo '
                    <li>
                        <form class="dropdown-item  p-0 my-1" action="Queries/addMember.php" method="post">
                            <input type="hidden" name="trainerId" value="'. $trainerId . '"> 
                            <input type="hidden" name="memberId" value="'. $remainingIds[$i] .'">
                            <input class = "border-0 bg-primary text-light w-100 rounded py-1"  type="submit" value="'. $remainingNames[$i] .'">
                        </form>
                    </li>';
                }
                echo '</ul>
              </div>
              </div>';
            }

            
        }
    ?>
    </body>
</html>
