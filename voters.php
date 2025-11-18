<?php 
    include 'db.php';

    //initialize variables
    $voterID = "";
    $voterPass = "";
    $voterFname = "";
    $voterMname = "";
    $voterLname = "";
    $voterStat = "active";
    $voted = "N";

    //deactivate
    if(isset($_GET['deactivate'])) {
        $voterID = $_GET['deactivate'];
        $connection->query("UPDATE Voters SET voterStat='inactive' WHERE voterID='$voterID'");
        header("Location:".$_SERVER['PHP_SELF']);
        exit;
    }

    //edit
    if(isset($_GET['edit'])) {
        $voterID = $_GET['edit'];
        $row = $connection->query("SELECT * FROM Voters WHERE voterID='$voterID'")->fetch_assoc();
        if($row) {
            $voterPass = $row['voterPass'];
            $voterFname = $row['voterFname'];
            $voterMname = $row['voterMname'];
            $voterLname = $row['voterLname'];
            $voterStat = $row['voterStat'];
            $voted = $row['voted'];
            
        }
    }

    // add && update if else 
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $voterID = $_POST['voterID'];
        $voterPass = password_hash($_POST['voterPass'], PASSWORD_DEFAULT);
        $voterFname = $_POST['voterFname'];
        $voterMname = $_POST['voterMname'];
        $voterLname = $_POST['voterLname'];
        $voterStat = $_POST['voterStat'];
        $voted = $_POST['voted'];
        
        $check = $connection->query("SELECT voterID FROM Voters WHERE voterID='$voterID'");

        if($check->num_rows == 0) {
            $sql ="INSERT INTO Voters(voterID,  voterPass, voterFname, voterMname, voterLname, voterStat, voted)
            VALUES('$voterID', '$voterPass', '$voterFname', '$voterMname', '$voterLname', 
            '$voterStat', '$voted')";
        } else {
            $sql = "UPDATE Voters SET voterFname='$voterFname', voterMname='$voterMname', 
            voterLname='$voterLname', voterStat='$voterStat', voted='$voted' WHERE voterID='$voterID'";
        }
        $connection->query($sql);
        header("Location:".$_SERVER['PHP_SELF']);
        exit;
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>VOTERS</title>
    </head>
    <body>
        <h2>VOTERS MANAGEMENT</h2>
        <form method="POST">
            VOTER ID : <input type="text" name="voterID" value="<?php echo $voterID; ?>" required>
            <br><br>
            FIRST NAME : <input name="voterFname" value="<?php echo $voterFname; ?>" required>
            <br><br>
            MIDDLE NAME : <input name="voterMname" value="<?php echo $voterMname; ?>" required>
            <br><br>
            LAST NAME : <input name="voterLname" value="<?php echo $voterLname; ?>" required>
            <br><br>
            PASSWORD : <input name="voterPass" placeholder="Enter password">
            <br><br>
            STATUS : 
            <select name="voterStat">
                <option value="active"><?php if($voterStat == 'active') echo "selected";?>ACTIVE</option>
                <option value="inactive"><?php if($voterStat == 'inactive') echo "selected";?>INACTIVE</option>
            </select>
            VOTED : 
            <select name="voted">
                <option value="N"><?php if($voted == 'N') echo "selected"; ?>N</option>
                <option value="Y"><?php if($voted == 'Y') echo "selected";?>Y</option>
            </select>
            <button type="submit"><?php echo $voterID ? "Update" : "Add"?></button>
        </form>
        <table border="2" cellpadding="7">
                <tr>
                    <th>VOTER ID</th>
                    <th>FIRST NAME</th>
                    <th>MIDDLE NAME</th>
                    <th>LAST NAME</th>
                    <th>STATUS</th>
                    <th>VOTED</th>
                    <th>ACTION</th>
                </tr>
                <?php 
                    $sql = "SELECT * FROM Voters";
                    $result = $connection->query($sql);
                    if($result->num_rows > 0) {
                        while($res = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>$res[voterID]</td>
                                <td>$res[voterFname]</td>
                                <td>$res[voterMname]</td>
                                <td>$res[voterLname]</td>
                                <td>$res[voterStat]</td>
                                <td>$res[voted]</td>
                                <td>
                                    <a href='?edit=$res[voterID]'>EDIT</a>
                                    <a href='?deactivate=$res[voterID]' onclick='return confirm(\"Are you sure you want to deactivate this record?\")'>DEACTIVATE</a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' align='center'>No data found.</td></tr>";
                    }
                ?>
        </table>
    </body>
</html>