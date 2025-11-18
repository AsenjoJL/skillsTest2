<?php 
    include 'db.php';
    session_start();

    //logout
    if(isset($_GET['logout'])) {
        session_destroy();
        header("Location: votes.php");
    }

    //login
    if(!isset($_SESSION['voterID'])) {
        $error = '';
        if(isset($_POST['login'])) {
            $voterID = $_POST['voterID'];
            $voterPass  = $_POST['voterPass'];

            $res = $connection->query("SELECT * FROM Voters WHERE voterID='$voterID' AND voterStat='active'");
            if($res && $res->num_rows > 0) {
                $row = $res->fetch_assoc();
                if(password_verify($voterPass, $row['voterPass'])) {
                    $_SESSION['voterID'] = $voterID;
                    header("Location: votes.php");
                } else {
                    echo "Wrong password!";
                }
            }
            else {
                echo "Voter not found!";
            }
        }
        ?>
        <h2>Login to Vote</h2>
        <form method="POST">
            <input type="text" name="voterID" placeholder="Voter ID" required>
            <input type="password" name="voterPass" placeholder="Password" required>
            <input type="submit" name="login" value="login">
        </form>
        <?php
        exit;
    }

    //voter info
    $voterID = $_SESSION['voterID'];
    $res = $connection->query("SELECT voted FROM Voters WHERE voterID='$voterID' AND voterStat='active'");
    $hasVoted = ($res->fetch_assoc()['voted'] === 'Y');

    //voting
    if(isset($_POST['submit_vote']) && !$hasVoted) {
        foreach($_POST['votes'] AS $posID => $candID) {
            if($candID) {
                $connection->query("INSERT IGNORE Votes(posID, voterID, candID)
                VALUES('$posID', '$voterID', '$candID')");
            }
        }
        $connection->query("UPDATE Voters SET voted='Y'");
        echo "<script>alert('Vote submitted'); window.location='results.php'</script>";
        exit;
    }
    $positions = $connection->query("SELECT * FROM Positions WHERE posStat='open'");
?>
<h2>Voting Interface</h2>
<p>Welcome, <?php echo htmlspecialchars($voterID);?>!</p>
<?php if($hasVoted) echo "<p>You have already voted.</p>";?>

<form method="POST">
    <?php 
        if($positions && $positions->num_rows > 0) {
            while($pos = $positions->fetch_assoc()) {
                echo "<h3>".htmlspecialchars($pos['posName'])."</h3>";
                echo "<select name='votes[".$pos['posID']."]' ".($hasVoted ? "disabled" : "").">";
                echo "<option value=''>Select Candidate</option>";

                $cands = $connection->query("SELECT * FROM Candidates WHERE posID=".$pos['posID']." AND candStat='active'");
                while($cand = $cands->fetch_assoc()) {
                    $candName = (htmlspecialchars($cand['candFname']. "" .$cand['candMname']. "" .$cand['candLname']));
                    echo "<option value=' ".$cand['candID']." '>$candName</option>";
                }
                echo "</select>";
            }
        }
        else {
            echo "No position available!";
        }
    ?>
    <input type="submit" name="submit_vote" value="Submit Vote" <?php if($hasVoted) echo "disabled";?>>
</form>
<p><a href="votes.php?logout=1">Logout</a></p>