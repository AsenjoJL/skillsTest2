<?php 
    include 'db.php';

    //fetch positions
    $positions = $connection->query("SELECT * FROM Positions WHERE posStat='open'");
    $results = [];

    while($posRow = $positions->fetch_assoc()) {
        $totalVoteForPosition = $connection->query("SELECT COUNT(*)
        AS count FROM Votes WHERE posID=".$posRow['posID'])->fetch_assoc()['count'];

        $results[$posRow['posID']] = ["positions"=> $posRow['posName'], "candidates"=>[]];

        //get all active candidates for this positions
        $candidates = $connection->query("SELECT * FROM Candidates WHERE posID=".$posRow['posID']." AND candStat='active' ");

        //get votes
        while($candRow = $candidates->fetch_assoc()) {
            $candVotes = $connection->query("SELECT COUNT(*)
            AS count FROM Votes WHERE candID=".$candRow['candID'])->fetch_assoc()['count'];

        //percentage calculation
        $percentage = $totalVoteForPosition > 0
        ? round(($candVotes / $totalVoteForPosition) * 100, 2) : 0;
        
        $results[$posRow["posID"]]["candidates"][] = ["name"=> $candRow["candFname"]. 
        "" .$candRow["candMname"]. "" .$candRow["candLname"], "votes"=> $candVotes, "percentage"=> $percentage];
        }
    }
?>
<!DOCTYPE html>
<html>
    <head><title>ELECTION RESULTS</title></head>
    <body>
        <h2>ELECTION RESULTS</h2>
        <?php foreach($results as $posID => $data):?>
            <table border="2" cellpadding="5" cellspacing="0" width="400">
                <tr>
                    <th colspan="3" text-align="left">
                        <?= htmlspecialchars($data["positions"])?>
                    </th>
                </tr>
                <?php foreach($data["candidates"] as $candidates) :?>
                <tr>
                    <td><?= htmlspecialchars($candidates["name"])?></td>
                    <td style="text-align: center;"><?= ($candidates["votes"])?></td>
                    <td style="text-align: center;"><?= ($candidates["percentage"])?>%</td>
                </tr>
                <?php endforeach; ?>
                <br>
            </table>
            <br><br>
        <?php endforeach; ?>
        <p><a href="votes.php">Back to Voting Page</a></p>
    </body>
</html>