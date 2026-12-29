
<?php
// Start or continue the user's session.
session_start();

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");     // If there is no user ID, send them to the login page.
    exit();     // Stop executing the rest of this file.

}

// $_SESSION stores information about the current user.
// isset() checks whether a variable exists.
// ! means NOT.
// header() redirects the browser to another page.
// exit stops the PHP script.


// require_once "db.php";

// Load the database connection file.
require_once __DIR__ . "/config/db.php";


// Create a new question
function createQuestion() {
    $number1 = random_int(1, 10);
    $number2 = random_int(1, 10);

    $answer = $number1 + $number2;

    return [
        "number1" => $number1,
        "number2" => $number2,
        "answer" => $answer
    ];
}

// Start a new game
function startGame() {
    $question = createQuestion();

    return [
        "question_number" => 1,
        "score" => 0,
        "number1" => $question["number1"],
        "number2" => $question["number2"],
        "answer" => $question["answer"],
        "answered" => false,
        "completed" => false,
        "feedback" => "",
        "saved" => false
    ];
}

// Create the game if one doesn't exist  // Check whether the player submitted an answer.
if (!isset($_SESSION["game"])) {
    $_SESSION["game"] = startGame();
}

$game = &$_SESSION["game"];

// Handle submitted answers
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    // Check the answer
    if ($action === "answer" &&
        !$game["answered"] &&
        !$game["completed"]) {

        $submittedAnswer = filter_var(
            $_POST["answer"] ?? "",
            FILTER_VALIDATE_INT
        );

        if ($submittedAnswer === false) {

            $game["feedback"] = "Please enter a whole number.";

        } else {

            if ($submittedAnswer === $game["answer"]) {

                $game["score"]++;

                $game["feedback"] = "Correct! Great job!";

            } else {

                $game["feedback"] =
                    "Incorrect! The correct answer was " .
                    $game["answer"];

            }

            $game["answered"] = true;

            // Save the final score after question 10
            if ($game["question_number"] === 10) {

                $userId = $_SESSION["user_id"];
                $finalScore = $game["score"];

                $stmt = $conn->prepare(
                    "INSERT INTO scores (user_id, score)
                     VALUES (?, ?)"
                );

                if ($stmt) {

                    $stmt->bind_param(
                        "ii",
                        $userId,
                        $finalScore
                    );

                    if ($stmt->execute()) {
                        $game["saved"] = true;
                    }

                    $stmt->close();
                }

                $game["completed"] = true;
            }
        }
    }

    // Move to the next question
    if ($action === "next" &&
        $game["answered"] &&
        !$game["completed"]) {

        $question = createQuestion();

        $game["question_number"]++;

        $game["number1"] = $question["number1"];
        $game["number2"] = $question["number2"];
        $game["answer"] = $question["answer"];

        $game["answered"] = false;
        $game["feedback"] = "";
    }

    // Start another game
    if ($action === "restart" && $game["completed"]) {
        $_SESSION["game"] = startGame();
        $game = &$_SESSION["game"];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <link rel="stylesheet" href="styles.css"> -->

    <title>Math Competition</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: lightblue;
            text-align: center;
            padding: 50px 15px;
        }

        .game {
            background-color: white;
            max-width: 420px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            color: #333;
        }

        h2 {
            font-size: 35px;
        }

        .stats {
            background-color: #eef5ff;
            padding: 12px;
            border-radius: 8px;
        }

        input {
            padding: 12px;
            width: 120px;
            font-size: 18px;
        }

        button {
            padding: 12px 20px;
            background-color: blue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background-color: darkblue;
        }

        .feedback {
            font-weight: bold;
            margin: 20px 0;
        }

        a {
            display: inline-block;
            margin-top: 20px;
        }

    </style>

</head>

<body>

<div class="game">

    <h1>Math Competition</h1>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["fullname"]); ?>!
    </p>

    <div class="stats">

        <p>
            Score:
            <?php echo $game["score"]; ?>
        </p>

        <p>
            Question:
            <?php echo $game["question_number"]; ?> / 10
        </p>

    </div>

    <?php if (!$game["completed"]): ?>

        <h2>
            <?php echo $game["number1"]; ?>
            +
            <?php echo $game["number2"]; ?>
            = ?
        </h2>

        <?php if (!$game["answered"]): ?>

            <form method="POST">

                <input
                    type="number"
                    name="answer"
                    placeholder="Your answer"
                    required
                >

                <br>

                <button type="submit" name="action"
                        value="answer">
                    Submit Answer
                </button>

            </form>

        <?php else: ?>

            <p class="feedback">
                <?php echo htmlspecialchars($game["feedback"]); ?>
            </p>

            <form method="POST">

                <button type="submit" name="action"
                        value="next">
                    Next Question
                </button>

            </form>

        <?php endif; ?>

    <?php else: ?>

        <h2>Competition Complete!</h2>

        <h3>
            Your final score:
            <?php echo $game["score"]; ?> / 10
        </h3>

        <?php if ($game["saved"]): ?>

            <p>Your score has been saved successfully!</p>

        <?php else: ?>

            <p>We couldn't save your score. Please check your database connection.</p>

        <?php endif; ?>

        <form method="POST">

            <button type="submit" name="action"
                    value="restart">
                Play Again
            </button>

        </form>

    <?php endif; ?>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
