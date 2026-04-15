<?php
session_start();

if (!isset($_SESSION["loggedInUser"])) {
    header("Location: login.php");
    exit;
}

require "connection.php";

$userId = $_SESSION["loggedInUser"];

if (isset($_GET["unlock"])) {
    $relicId = $_GET["unlock"];

    $check = $pdo->prepare("
        SELECT 1 FROM user_unlocked 
        WHERE user_id = ? AND relic_id = ?
    ");
    $check->execute([$userId, $relicId]);

    if (!$check->fetch()) {
        $stmt = $pdo->prepare("
            INSERT INTO user_unlocked (user_id, relic_id)
            VALUES (?, ?)
        ");
        $stmt->execute([$userId, $relicId]);
    }
}

$rarity = $_GET["rarity"] ?? "";
$search = $_GET["search"] ?? "";

$sql = "SELECT * FROM relics WHERE 1";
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
$relics = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Relics</title>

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
            width: 100px;
        }

        .unlock {
            background: green;
            padding: 8px;
            display: inline-block;
        }

        .unlocked {
            background: gray;
            padding: 8px;
            display: inline-block;
        }
    </style>
</head>

<body>

    <h1>Slay the Spire Relics</h1>

    <form method="GET" style="margin-bottom:20px;">
        <input type="text" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>" style="padding:8px; width:200px; font-size:16px;">
        <select name="rarity" style="padding:8px; font-size:16px;">
            <option value="">All</option>
            <option value="Starter Relic">Starter</option>
            <option value="Common Relic">Common</option>
            <option value="Uncommon Relic">Uncommon</option>
            <option value="Rare Relic">Rare</option>
            <option value="Shop Relic">Shop</option>
            <option value="Event Relic">Event</option>
            <option value="Ancient Relic">Ancient</option>
        </select>
        <button type="submit" style="padding:8px 16px; font-size:16px; cursor:pointer;">Search</button>
    </form>

    <?php
    function omzetten_html($description, $color)
    {
        $description = str_replace("[$color]", "<span style='color:$color;'>", $description);
        $description = str_replace("[/$color]", "</span>", $description);

        return $description;
    }

    $colors = ["gold", "red", "green", "purple", "blue"];
    ?>

    <?php foreach ($relics as $relic): ?>
        <div class="card">
            <h2><?= htmlspecialchars($relic["name"]) ?></h2>

            <?php if ($relic["image"]): ?>
                <img src="https://spire-codex.com<?= htmlspecialchars($relic["image"]) ?>">
            <?php endif; ?>

            <p><b>Rarity:</b> <?= htmlspecialchars($relic["rarity"]) ?></p>

            <p>
                <?php
                $description = htmlspecialchars($relic["description"]);
                foreach ($colors as $color) {
                    $description = omzetten_html($description, $color);
                }
                echo $description;
                ?>
            </p>

            <?php
            $check = $pdo->prepare("
                SELECT 1 FROM user_unlocked 
                WHERE user_id = ? AND relic_id = ?
            ");
            $check->execute([$userId, $relic["id"]]);
            $isUnlocked = $check->fetch();
            ?>

            <?php if ($isUnlocked): ?>
                <span class="unlocked">Unlocked</span>
            <?php else: ?>
                <a class="unlock" href="?unlock=<?= $relic["id"] ?>">Unlock</a>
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