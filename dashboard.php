
<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

require_once __DIR__ . "/config/db.php";

$userId = $_SESSION["user_id"];

// Get user statistics
$stmt = $conn->prepare(
    "SELECT
        COUNT(*) AS games_played,
        COALESCE(SUM(score), 0) AS total_score,
        COALESCE(MAX(score), 0) AS best_score
     FROM scores
     WHERE user_id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$stats = $stmt->get_result()->fetch_assoc();

$stmt->close();

// Get recent game history
$stmt = $conn->prepare(
    "SELECT score, played_at
     FROM scores
     WHERE user_id = ?
     ORDER BY played_at DESC
     LIMIT 10"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$history = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>My Dashboard</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: lightblue;
            text-align: center;
            padding: 40px 15px;
        }

        .container {
            background-color: white;
            max-width: 650px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
        }

        .statistics {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 10px;
        }

        .stat-box {
            background-color: #eef5ff;
            padding: 15px;
            border-radius: 8px;
            flex: 1;
            min-width: 120px;
        }

        .stat-box h2 {
            color: blue;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border-bottom: 1px solid #ddd;
            padding: 12px;
        }

        th {
            background-color: #eef5ff;
        }

        a {
            display: inline-block;
            margin: 12px;
        }

        .start-button {
            background-color: blue;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            text-decoration: none;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Math Competition Dashboard</h1>

    <h2>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["fullname"]); ?>!
    </h2>

    <p>Here is your competition progress.</p>

    <div class="statistics">

        <div class="stat-box">

            <h2>
                <?php echo $stats["games_played"]; ?>
            </h2>

            <p>Games Played</p>

        </div>

        <div class="stat-box">

            <h2>
                <?php echo $stats["total_score"]; ?>
            </h2>

            <p>Total Points</p>

        </div>

        <div class="stat-box">

            <h2>
                <?php echo $stats["best_score"]; ?>
            </h2>

            <p>Best Score</p>

        </div>

    </div>

    <br>

    <a href="game.php" class="start-button">
        Start Competition
    </a>

    <h2>Recent Game History</h2>

    <table>

        <tr>
            <th>Score</th>
            <th>Date Played</th>
        </tr>

        <?php if ($history->num_rows > 0): ?>

            <?php while ($row = $history->fetch_assoc()): ?>

                <tr>

                    <td>
                        <?php echo $row["score"]; ?> / 10
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["played_at"]); ?>
                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="2">
                    No games played yet.
                </td>
            </tr>

        <?php endif; ?>

    </table>

    <br>

    <a href="logout.php">Logout</a>

</div>

</body>
</html>

<?php
$stmt->close();
?>
