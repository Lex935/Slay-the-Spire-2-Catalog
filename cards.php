<?php
session_start();

if (!isset($_SESSION["loggedInUser"])) {
    header("Location: login.php");
    exit;
}

require "connection.php";

$userId = $_SESSION["loggedInUser"];

if (isset($_GET["unlock"])) {
    $cardId = $_GET["unlock"];

    $check = $pdo->prepare("
        SELECT 1 FROM user_unlocked 
        WHERE user_id = ? AND card_id = ?
    ");
    $check->execute([$userId, $cardId]);

    if (!$check->fetch()) {
        $stmt = $pdo->prepare("
            INSERT INTO user_unlocked (user_id, card_id)
            VALUES (?, ?)
        ");
        $stmt->execute([$userId, $cardId]);
    }
}

$rarity = $_GET["rarity"] ?? "";
$search = $_GET["search"] ?? "";

$sql = "SELECT * FROM cards WHERE 1";
$params = [];

if ($rarity) {
    $sql .= " AND rarity = ?";
    $params[] = $rarity;
}

if ($search) {
    $sql .= " AND name LIKE ?";
    $params[] = "%$search%";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cards = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Cards</title>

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

        a {
            display: inline-block;
            margin: 10px;
            padding: 8px;
            background: black;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .unlock {
            background: green;
        }

        .unlocked {
            background: gray;
        }

        .gold {
            color: gold;
        }
    </style>
</head>

<body>

    <h1>Slay the Spire Cards</h1>

    <form method="GET" style="margin-bottom:20px;">
        <input type="text" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>" style="padding:8px; width:200px; font-size:16px;">
        <select name="rarity" style="padding:8px; font-size:16px;">
            <option value="">All</option>
            <option value="Basic">Basic</option>
            <option value="Common">Common</option>
            <option value="Uncommon">Uncommon</option>
            <option value="Rare">Rare</option>
            <option value="Ancient">Ancient</option>
            <option value="Token">Token</option>
        </select>
        <button type="submit" style="padding:8px 16px; font-size:16px; cursor:pointer;">Search</button>
    </form>

    <?php foreach ($cards as $card):
        $description = htmlspecialchars($card["description"]);
        $description = str_replace("[gold]", "<span style='color:gold;'>", $description);
        $description = str_replace("[/gold]", "</span>", $description);
    ?>
        <div class="card">
            <h2><?= htmlspecialchars($card["name"]) ?></h2>

            <?php if ($card["image"]): ?>
                <img src="https://spire-codex.com<?= htmlspecialchars($card["image"]) ?>">
            <?php endif; ?>

            <p><b>Type:</b> <?= htmlspecialchars($card["type"]) ?></p>
            <p><b>Cost:</b> <?= htmlspecialchars($card["cost"]) ?></p>
            <p><b>Rarity:</b> <?= htmlspecialchars($card["rarity"]) ?></p>
            <p><?= $description ?></p>

            <?php
            $check = $pdo->prepare("
        SELECT 1 FROM user_unlocked 
        WHERE user_id = ? AND card_id = ?
    ");
            $check->execute([$userId, $card["id"]]);
            $isUnlocked = $check->fetch();
            ?>

            <?php if ($isUnlocked): ?>
                <span class="unlocked">Unlocked</span>
            <?php else: ?>
                <a class="unlock" href="?unlock=<?= $card["id"] ?>">Unlock</a>
            <?php endif; ?>

        </div>
    <?php endforeach; ?>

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