
<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION["fullname"];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Math Competition Game</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: lightblue;
            text-align: center;
            padding: 50px 15px;
            min-height: 100vh;
            box-sizing: border-box;
        }

        .game {
            background-color: white;
            max-width: 400px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-sizing: border-box;
        }

        h1 {
            color: #333;
        }

        h2 {
            color: #333;
            font-size: 32px;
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
            margin: 5px;
        }

        button:hover {
            background-color: darkblue;
        }

        #result {
            font-size: 18px;
            font-weight: bold;
        }

        .stats {
            margin: 20px 0;
            font-weight: bold;
        }

        .dashboard-link {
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
            <?php echo htmlspecialchars($username); ?>!
        </p>

        <div class="stats">
            <p>Score: <span id="score">0</span></p>
            <p>Question: <span id="questionNumber">1</span></p>
        </div>

        <h2 id="question">5 + 3 = ?</h2>

        <input
            type="number"
            id="answer"
            placeholder="Answer"
        >

        <br><br>

        <button id="submitButton" onclick="checkAnswer()">
            Submit Answer
        </button>

        <p id="result"></p>

        <button id="nextButton" onclick="nextQuestion()" hidden>
            Next Question
        </button>

        <br>

        <a class="dashboard-link" href="dashboard.php">
            Back to Dashboard
        </a>

    </div>

    <script>

        // Game variables
        let score = 0;
        let questionNumber = 1;

        let num1;
        let num2;
        let correctAnswer;

        // Generate a random question
        function generateQuestion() {

            num1 = Math.floor(Math.random() * 10) + 1;
            num2 = Math.floor(Math.random() * 10) + 1;

            correctAnswer = num1 + num2;

            document.getElementById("question").innerHTML =
                num1 + " + " + num2 + " = ?";

            document.getElementById("answer").value = "";

            document.getElementById("result").innerHTML = "";

            document.getElementById("submitButton").hidden = false;

            document.getElementById("nextButton").hidden = true;

        }

        // Check the user's answer
        function checkAnswer() {

            let answer = document.getElementById("answer").value;

            let result = document.getElementById("result");

            if (answer === "") {

                result.innerHTML = "Please enter an answer.";

                return;
            }

            if (Number(answer) === correctAnswer) {

                score++;

                result.innerHTML = "Correct! Great job!";

            } else {

                result.innerHTML =
                    "Incorrect! The correct answer was " + correctAnswer;

            }

            document.getElementById("score").innerHTML = score;

            document.getElementById("submitButton").hidden = true;

            document.getElementById("nextButton").hidden = false;

            document.getElementById("answer").disabled = true;

        }

        // Move to the next question
        function nextQuestion() {

            questionNumber++;

            document.getElementById("questionNumber").innerHTML =
                questionNumber;

            document.getElementById("answer").disabled = false;

            generateQuestion();

        }

        // Start the game
        generateQuestion();

    </script>

</body>
</html>
