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

    $oldData = null; // store old row for edit
    $isEdit = isset($_GET['edit']);

    //deactivate
    if(isset($_GET['deactivate'])) {
        $voterID = $_GET['deactivate'];
        $connection->query("UPDATE Voters SET voterStat='inactive' WHERE voterID='$voterID'");
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }

    //edit
    if(isset($_GET['edit'])) {
        $voterID = $_GET['edit'];
        $row = $connection->query("SELECT * FROM Voters WHERE voterID='$voterID'")->fetch_assoc();

        if($row) {
            $oldData = $row;
            $voterPass = $row['voterPass'];
            $voterFname = $row['voterFname'];
            $voterMname = $row['voterMname'];
            $voterLname = $row['voterLname'];
            $voterStat = $row['voterStat'];
            $voted = $row['voted'];
        }
    }

    // add && update
    if($_SERVER['REQUEST_METHOD'] == 'POST') {

        $voterID = $_POST['voterID'];
        $voterFname = $_POST['voterFname'];
        $voterMname = $_POST['voterMname'];
        $voterLname = $_POST['voterLname'];
        $voterStat = $_POST['voterStat'];
        $voted = $_POST['voted'];

        // password handling
        if($isEdit && $oldData) {
            if(!empty($_POST['voterPass'])) {
                $voterPass = password_hash($_POST['voterPass'], PASSWORD_DEFAULT);
            } else {
                $voterPass = $oldData['voterPass'];
            }
        } else {
            $voterPass = password_hash($_POST['voterPass'], PASSWORD_DEFAULT);
        }

        // check if adding or updating
        $check = $connection->query("SELECT voterID FROM Voters WHERE voterID='$voterID'");

        if($check->num_rows == 0) {
            // add
            $sql = "INSERT INTO Voters(voterID, voterPass, voterFname, voterMname, voterLname, voterStat, voted)
                    VALUES('$voterID', '$voterPass', '$voterFname', '$voterMname', '$voterLname', '$voterStat', '$voted')";
        } else {
            // update
            $sql = "UPDATE Voters SET 
                        voterPass='$voterPass',
                        voterFname='$voterFname',
                        voterMname='$voterMname',
                        voterLname='$voterLname',
                        voterStat='$voterStat',
                        voted='$voted'
                    WHERE voterID='$voterID'";
        }

        $connection->query($sql);
        header("Location: ".$_SERVER['PHP_SELF']);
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
            VOTER ID : 
            <input 
                type="text" 
                name="voterID" 
                value="<?php echo $voterID; ?>" 
                <?php echo $isEdit ? 'readonly' : 'required'; ?>
            >
            <br><br>

            FIRST NAME : 
            <input name="voterFname" value="<?php echo $voterFname; ?>" required>
            <br><br>

            MIDDLE NAME : 
            <input name="voterMname" value="<?php echo $voterMname; ?>" required>
            <br><br>

            LAST NAME : 
            <input name="voterLname" value="<?php echo $voterLname; ?>" required>
            <br><br>

            PASSWORD : 
            <input type="password" name="voterPass" placeholder="Leave blank to keep old password">
            <br><br>

            STATUS :
            <select name="voterStat">
                <option value="active" <?php if($voterStat=='active') echo 'selected'; ?>>ACTIVE</option>
                <option value="inactive" <?php if($voterStat=='inactive') echo 'selected'; ?>>INACTIVE</option>
            </select>
            <br><br>

            VOTED :
            <select name="voted">
                <option value="N" <?php if($voted=='N') echo 'selected'; ?>>N</option>
                <option value="Y" <?php if($voted=='Y') echo 'selected'; ?>>Y</option>
            </select>
            <br><br>

            <button type="submit"><?php echo $isEdit ? "Update" : "Add"; ?></button>
        </form>

        <br><br>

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
                                    <a href='?edit=$res[voterID]'>EDIT</a> |
                                    <a href='?deactivate=$res[voterID]' onclick='return confirm(\"Deactivate this voter?\")'>DEACTIVATE</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' align='center'>No data found.</td></tr>";
                }
            ?>
        </table>
    </body>
</html>
