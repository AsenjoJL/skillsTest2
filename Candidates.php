<?php 
    include 'db.php';

    //initialize variables
    $candID = "";
    $candFname = "";
    $candMname = "";
    $candLname = "";
    $candStat = "active";
    $posID = "";

    //deactivate
    if(isset($_GET['deactivate'])) {
        $candID = $_GET['deactivate'];
        $connection->query("UPDATE Candidates SET candStat='inactive' WHERE candID='$candID'");
        header("Location:".$_SERVER['PHP_SELF']);
        exit;
    }

    //edit
    if(isset($_GET['edit'])) {
        $candID = $_GET['edit'];
        $row = $connection->query("SELECT c.*, p.posName FROM Candidates c 
        JOIN Positions p ON c.posID = p.posID WHERE candID='$candID'")->fetch_assoc();
        if($row) {
            $candFname = $row['candFname'];
            $candMname = $row['candMname'];
            $candLname = $row['candLname'];
            $candStat = $row['candStat'];
            $posID = $row['posID'];
        }
    }

    $positions = $connection->query("SELECT * FROM Positions WHERE posStat='open'");
    
    // add && update if else 
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $candID = $_POST['candID'];
        $candFname = $_POST['candFname'];
        $candMname = $_POST['candMname'];
        $candLname = $_POST['candLname'];
        $candStat = $_POST['candStat'];
        $posID = $_POST['posID'];
        if($candFname && $candMname && $candLname && $candStat) {
            if($candID == "") {
                $sql = "INSERT INTO Candidates(candFname, candMname, candLname, posID, candStat)
                VALUES('$candFname', '$candMname', '$candLname', '$posID', '$candStat')";
            } else {
                $sql = "UPDATE Candidates SET candFname='$candFname', candMname='$candMname', 
                candLname='$candLname', posID='$posID', candStat='$candStat' WHERE candID='$candID'";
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
        <title>CANDIDATES</title>
    </head>
    <body>
        <h2>CANDIDATES MANAGEMENT</h2>
        <form method="POST">
            <input type="hidden" name="candID" value="<?php echo $candID; ?>">
            FIRST NAME : <input name="candFname" value="<?php echo $candFname; ?>" required>
            MIDDLE NAME : <input name="candMname" value="<?php echo $candMname; ?>" required>
            LAST NAME : <input name="candLname" value="<?php echo $candLname; ?>" required>
            POSITION : 
            <select name="posID">
                <option value="">SELECT POSITION</option>
                <?php 
                    while($pos = $positions->fetch_assoc()) {
                        $selected = ($pos['posID'] == $posID) ? "selected" : "";
                        echo "<option value='{$pos['posID']}' $selected>{$pos['posName']}</option>";
                    }
                ?>
            </select>
            STATUS :
             <select name="candStat">
                <option value="active"<?php if($candStat == 'active') echo "selected";?>>ACTIVE</option>
                <option value="inactive" <?php if($candStat == 'inactive') echo "selected"; ?>>INACTIVE</option>
            </select>
            <button type="submit"><?php echo $candID ? "Update" : "Add"?></button>
        </form>
        <table border="2" cellpadding="7">
            <tr>
                <th>ID</th>
                <th>FIRST NAME</th>
                <th>MIDDLE NAME</th>
                <th>LAST NAME</th>
                <th>POSITION</th>
                <th>STATUS</th>
                <th>ACTION</th>
            </tr>
            <?php 
                $sql = "SELECT * FROM Candidates c JOIN Positions p ON c.posID=p.posID";
                $results = $connection->query($sql);
                if($results->num_rows > 0) {
                    while($res = $results->fetch_assoc()) {
                        echo "<tr>
                            <td>$res[candID]</td>
                            <td>$res[candFname]</td>
                            <td>$res[candMname]</td>
                            <td>$res[candLname]</td>
                            <td>$res[posName]</td>
                            <td>$res[candStat]</td>
                            <td>
                                <a href='?edit=$res[candID]'>EDIT</a>
                                <a href='?deactivate=$res[candID]' onclick='return confirm(\"Are you sure you want to deactivate this record?\")'>DEACTIVATE</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' align='center'>No data found.</td></tr>";
                }
            ?>
        </table>
    </body>
</html>