<?php
session_start();
if (!isset($_SESSION["loggedInUser"])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/connection.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Home</title>
    <style>
        body {
            background-color: darkblue;
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            flex-direction: column;
            color: white;
        }

        .container {
            text-align: center;
        }

        a,
        button {
            display: block;
            margin: 10px auto;
            padding: 10px 20px;
            background: black;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
            border: none;
        }

        a:hover,
        button:hover {
            background: #1d4ed8;
        }

        button:disabled {
            background: gray;
            cursor: not-allowed;
        }

        .message {
            color: lightgreen;
            margin-top: 15px;
            white-space: pre-line;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Welcome</h1>

        <button id="importBtn" onclick="importData()">Import Cards & Relics</button>

        <div id="message" class="message"></div>

        <a href="relics.php">Slay the Spire 2 Relics</a>
        <a href="cards.php">Slay the Spire 2 Cards</a>
        <a href="unlocked.php">Your Unlocked Cards and Relics</a>
        <a href="logout.php">Logout</a>
    </div>

    <script>
        async function importData() {
            const messageEl = document.getElementById('message');
            const btn = document.getElementById('importBtn');

            messageEl.textContent = "⏳ Importing...";
            messageEl.classList.remove("error");

            btn.disabled = true;
            btn.textContent = "Importing...";

            try {
                const res = await fetch('import_api.php');

                if (!res.ok) {
                    throw new Error("Server error: " + res.status);
                }

                const text = await res.text();

                messageEl.textContent = text;
                btn.textContent = "Import Again";

            } catch (err) {
                messageEl.textContent = "❌ " + err.message;
                messageEl.classList.add("error");
                btn.textContent = "Try Again";
            }

            btn.disabled = false;
        }
    </script>
</body>

</html>