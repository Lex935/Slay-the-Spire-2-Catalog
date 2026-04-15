<?php
require __DIR__ . '/connection.php';

/**
 * Fetch JSON from API
 */
function fetch_json($url) {
    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERAGENT => 'Mozilla/5.0',
        CURLOPT_FOLLOWLOCATION => true
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        echo "❌ cURL error: " . curl_error($ch) . "<br>";
        return null;
    }

    curl_close($ch);

    return json_decode($response, true);
}

/**
 * URLs
 */
$cardsUrl = "https://spire-codex.com/api/cards";
$relicsUrl = "https://spire-codex.com/api/relics";

/**
 * Fetch data
 */
$cardsData = fetch_json($cardsUrl);
$relicsData = fetch_json($relicsUrl);

if (!$cardsData || !$relicsData) {
    echo "❌ Failed to fetch API";
    exit;
}

/**
 * IMPORT CARDS
 */
$stmtCards = $pdo->prepare("
    INSERT INTO cards (name, type, rarity, description, image)
    VALUES (?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE name = name
");

$countCards = 0;

foreach ($cardsData as $card) {
    $stmtCards->execute([
        $card['name'] ?? null,
        $card['type'] ?? null,
        $card['rarity'] ?? null,
        $card['description'] ?? null,
        $card['image_url'] ?? null
    ]);

    $countCards++;
}

/**
 * IMPORT RELICS
 */
$stmtRelics = $pdo->prepare("
    INSERT INTO relics (name, rarity, description, flavor, image)
    VALUES (?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE name = name
");

$countRelics = 0;

foreach ($relicsData as $relic) {
    $stmtRelics->execute([
        $relic['name'] ?? null,
        $relic['rarity'] ?? null,
        $relic['description'] ?? null,
        $relic['flavor'] ?? null,
        $relic['image_url'] ?? null
    ]);

    $countRelics++;
}

/**
 * Output
 */
echo "✅ Cards imported: $countCards<br>";
echo "✅ Relics imported: $countRelics";