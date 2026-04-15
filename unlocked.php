<?php
session_start();

if (!isset($_SESSION["loggedInUser"])) {
    header("Location: login.php");
    exit;
}

require "connection.php";

$userId = $_SESSION["loggedInUser"];

$stmt = $pdo->prepare("
    SELECT c.id, c.name, c.type, c.cost, c.rarity, c.description, c.image
    FROM user_unlocked uu
    JOIN cards c ON uu.card_id = c.id
    WHERE uu.user_id = ? AND uu.card_id IS NOT NULL
");
$stmt->execute([$userId]);
$cards = $stmt->fetchAll();

$stmt = $pdo->prepare("
    SELECT r.id, r.name, r.rarity, r.description, r.flavor, r.image
    FROM user_unlocked uu
    JOIN relics r ON uu.relic_id = r.id
    WHERE uu.user_id = ? AND uu.relic_id IS NOT NULL
");
$stmt->execute([$userId]);
$relics = $stmt->fetchAll();

function colorize($text)
{
    $colors = ["gold", "red", "green", "blue", "purple"];

    foreach ($colors as $color) {
        $text = str_replace("[$color]", "<span style='color:$color;'>", $text);
        $text = str_replace("[/$color]", "</span>", $text);
    }

    return $text;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Your Unlocked Items</title>

    <style>
        body {
            background-color: darkblue;
            font-family: Arial;
            color: white;
            text-align: center;
        }

        .card {
            background: black;
            padding: 15px;
            margin: 10px auto;
            width: 400px;
            border-radius: 8px;
        }

        img {
            width: 120px;
        }

        h1 {
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <h1>Your Unlocked Cards</h1>
    <?php if ($cards): ?>
        <?php foreach ($cards as $card): ?>
            <div class="card">
                <h2><?= htmlspecialchars($card["name"]) ?></h2>

                <?php if ($card["image"]): ?>
                    <img src="https://spire-codex.com<?= htmlspecialchars($card["image"]) ?>">
                <?php endif; ?>

                <p><b>Type:</b> <?= htmlspecialchars($card["type"]) ?></p>
                <p><b>Cost:</b> <?= htmlspecialchars($card["cost"]) ?></p>
                <p><b>Rarity:</b> <?= htmlspecialchars($card["rarity"]) ?></p>

                <?php
                $description = htmlspecialchars($card["description"]);
                $description = colorize($description);
                ?>
                <p><?= $description ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>You haven’t unlocked any cards yet.</p>
    <?php endif; ?>

    <h1>Your Unlocked Relics</h1>
    <?php if ($relics): ?>
        <?php foreach ($relics as $relic): ?>
            <div class="card">
                <h2><?= htmlspecialchars($relic["name"]) ?></h2>

                <?php if ($relic["image"]): ?>
                    <img src="https://spire-codex.com<?= htmlspecialchars($relic["image"]) ?>">
                <?php endif; ?>

                <p><b>Rarity:</b> <?= htmlspecialchars($relic["rarity"]) ?></p>

                <?php
                $description = htmlspecialchars($relic["description"]);
                $flavor = htmlspecialchars($relic["flavor"]);

                $description = colorize($description);
                $flavor = colorize($flavor);
                ?>

                <p><?= $description ?></p>
                <p><i><?= $flavor ?></i></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>You haven’t unlocked any relics yet.</p>
    <?php endif; ?>

    <a href="index.php" class="back-button">Back</a>

    <style>
        .back-button {
            position: fixed;
            top: 50%;
            left: 0;
            transform: translateY(-50%);
            background: orange;
            color: black;
            padding: 12px 20px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 0 8px 8px 0;
            box-shadow: 2px 2px 5px #000;
            z-index: 1000;
        }

        .back-button:hover {
            background: darkorange;
        }
    </style>

</body>

</html>