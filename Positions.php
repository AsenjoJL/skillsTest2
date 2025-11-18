<?php 
     include 'db.php';

     //initialize variables
     $posID = "";
     $posName = "";
     $numOfPositions = "";
     $posStat = "open";

     //deactivate
     if(isset($_GET['deactivate'])) {
        $posID = $_GET['deactivate'];
        $connection->query("UPDATE Positions SET posStat='closed' WHERE posID='$posID'");
        header("Location:".$_SERVER['PHP_SELF']);
        exit;
     }

     //edit
     if(isset($_GET['edit'])) {
        $posID = $_GET['edit'];
        $row = $connection->query("SELECT * FROM Positions WHERE posID='$posID'")->fetch_assoc();
        if($row) {
            $posName = $row['posName'];
            $numOfPositions = $row['numOfPositions'];
            $posStat = $row['posStat'];
        }
     }

     //add && update if else 
     if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $posID = $_POST['posID'];
        $posName = $_POST['posName'];
        $numOfPositions  = $_POST['numOfPositions'];
        $posStat = $_POST['posStat'];
        if($posName && $numOfPositions && $posStat) {
            if($posID == "") {
                $sql ="INSERT INTO Positions(posName, numOfPositions, posStat)
                VALUES('$posName', '$numOfPositions', '$posStat')";
            } else {
                $sql = "UPDATE Positions SET posName='$posName', numOfPositions='$numOfPositions', posStat='$posStat'
                WHERE posID='$posID'";
            }
            $connection->query($sql);
            header("Location:".$_SERVER['PHP_SELF']);
            exit;
        }
     }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>POSITIONS</title>
    </head>
    <body>
        <h2>POSITIONS MANAGEMENT</h2>
        <form method="POST">
            <input type="hidden" name="posID" value="<?php echo $posID; ?>">
            POSITION NAME : <input name="posName" value="<?php echo $posName; ?>" required>
            <br><br>
            NUMBER OF POSIITON : <input name="numOfPositions" value="<?php echo $numOfPositions; ?>" required>
            <br><br>
            STATUS :
            <select name="posStat">
                <option value="open" <?php if($posStat == 'open') echo $posID; ?>>OPEN</option>
                <option value="closed" <?php if($posStat == 'closed') echo $posID; ?>>CLOSED</option>
            </select>
            <br><br>
            <button type="submit"><?php echo $posID ? "Update" : "Add"?></button>
        </form>
        <table border="2">
            <tr>
                <th>ID</th>
                <th>POSITION NAME</th>
                <th>NUMBER OF POSITIONS</th>
                <th>STATUS</th>
                <th>ACTION</th>
            </tr>
            <?php 
                $sql = "SELECT * FROM Positions";
                $results = $connection->query($sql);
                if($results->num_rows > 0) {
                    while($res = $results->fetch_assoc()) {
                        echo "<tr>
                            <td>$res[posID]</td>
                            <td>$res[posName]</td>
                            <td>$res[numOfPositions]</td>
                            <td>$res[posStat]</td>
                            <td>
                                <a href='?edit=$res[posID]'>EDIT</a> |
                                <a href='?deactivate=$res[posID]' onclick='return confirm(\"Are you sure you want to deactivate this record?\")'>DEACTIVATE</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' align='center'>No data found.</td></tr>";
                }
            ?>
        </table>
    </body>
</html>