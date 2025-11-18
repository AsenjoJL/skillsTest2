<?php
// results.php - Election Results
include 'db.php';

// Fetch all open positions
$positions = $connection->query("SELECT * FROM Positions WHERE posStat='open'");

$results = [];

while($posRow = $positions->fetch_assoc()) {

    // Total votes for this position
    $totalVotesForPosition = $connection->query("
        SELECT COUNT(*) AS count 
        FROM Votes 
        WHERE posID = ".$posRow['posID']
    )->fetch_assoc()['count'];

    $results[$posRow["posID"]] = [
        "position" => $posRow["posName"],
        "candidates" => []
    ];

    // Get all active candidates for this position
    $candidates = $connection->query("
        SELECT * FROM Candidates 
        WHERE posID = ".$posRow['posID']." 
        AND candStat='active'
    ");

    while($candRow = $candidates->fetch_assoc()) {

        // Votes for this candidate
        $candVotes = $connection->query("
            SELECT COUNT(*) AS count 
            FROM Votes 
            WHERE candID = ".$candRow['candID']
        )->fetch_assoc()['count'];

        // Percentage calculation
        $percentage = $totalVotesForPosition > 0 
            ? round(($candVotes / $totalVotesForPosition) * 100, 2) 
            : 0;

        $results[$posRow["posID"]]["candidates"][] = [
            "name" => $candRow["candFname"]." ".$candRow["candMname"]." ".$candRow["candLname"],
            "votes" => $candVotes,
            "percentage" => $percentage
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Election Results</title>
</head>
<body>
    <h2>Election Results</h2>

    <?php foreach($results as $posID => $data): ?>

        <table border="1" cellpadding="5" cellspacing="0" width="400">
        
            <!-- Position header row -->
            <tr>
                <th colspan="3" style="text-align:left;">
                    <?= htmlspecialchars($data["position"]) ?>
                </th>
            </tr>

            <!-- Candidate rows -->
            <?php foreach($data["candidates"] as $candidate): ?>
            <tr>
                <td><?= htmlspecialchars($candidate["name"]) ?></td>
                <td style="text-align:center;"><?= $candidate["votes"] ?></td>
                <td style="text-align:center;"><?= $candidate["percentage"] ?>%</td>
            </tr>
            <?php endforeach; ?>

        </table>

        <br>

    <?php endforeach; ?>

    <p><a href="votes.php">Back to Voting Page</a></p>

</body>
</html>
