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
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
                background: #f4f4f4;
            }
            .container {
                max-width: 900px;
                margin: 0 auto;
                background: white;
                padding: 20px;
                border-radius: 5px;
            }
            h2 {
                color: #333;
                border-bottom: 2px solid #4CAF50;
                padding-bottom: 10px;
            }
            input, select {
                padding: 8px;
                margin: 5px 0;
                border: 1px solid #ddd;
                border-radius: 3px;
            }
            button {
                padding: 10px 20px;
                background: #4CAF50;
                color: white;
                border: none;
                border-radius: 3px;
                cursor: pointer;
            }
            button:hover {
                background: #45a049;
            }
            table {
                width: 100%;
                margin-top: 20px;
                border-collapse: collapse;
            }
            th {
                background: #4CAF50;
                color: white;
                padding: 10px;
                text-align: left;
            }
            td {
                padding: 10px;
                border-bottom: 1px solid #ddd;
            }
            tr:hover {
                background: #f5f5f5;
            }
            a {
                color: #4CAF50;
                text-decoration: none;
            }
            a:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h2>POSITIONS MANAGEMENT</h2>
            <form method="POST">
                <input type="hidden" name="posID" value="<?php echo $posID; ?>">
                POSITION NAME : <input name="posName" value="<?php echo $posName; ?>" required>
                <br><br>
                NUMBER OF POSITION : <input name="numOfPositions" value="<?php echo $numOfPositions; ?>" required>
                <br><br>
                STATUS :
                <select name="posStat">
                    <option value="open" <?php if($posStat == 'open') echo 'selected'; ?>>OPEN</option>
                    <option value="closed" <?php if($posStat == 'closed') echo 'selected'; ?>>CLOSED</option>
                </select>
                <br><br>
                <button type="submit"><?php echo $posID ? "Update" : "Add"?></button>
            </form>
            
            <table>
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
                                    <a href='?deactivate=$res[posID]' onclick='return confirm(\"Are you sure you to deactivate this record??\")'>DEACTIVATE</a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' align='center'>No data found.</td></tr>";
                    }
                ?>
            </table>
        </div>
    </body>
</html>