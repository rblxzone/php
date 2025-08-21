<?php
// Get the data sent from Roblox
$data = json_decode(file_get_contents('php://input'), true);

// Your Discord webhook URL (REPLACE WITH YOUR ACTUAL WEBHOOK)
$webhookURL = 'https://discord.com/api/webhooks/1403579924966539264/k-Lzegu6Vj0EcDRToOddCo9jAGTz1-HyWyoKNStojZYTUQgvanMaqsR0XRRkXmBDkfm5';

// Check if we received any data
if ($data) {
    // Prepare the data for Discord
    $discordData = [
        'content' => 'New Player Joined!',
        'embeds' => [
            [
                'title' => 'Player Information',
                'fields' => []
            ]
        ]
    ];

    // Loop through the received data and add it to the Discord embed
    foreach ($data as $key => $value) {
        $discordData['embeds'][0]['fields'][] = [
            'name' => $key,
            'value' => $value,
            'inline' => true
        ];
    }

    // Convert the data to JSON
    $jsonDiscordData = json_encode($discordData);

    // Send the data to the Discord webhook
    $ch = curl_init($webhookURL);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-type: application/json'));
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDiscordData);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $response = curl_exec($ch);
    curl_close($ch);

    // Log the response (for debugging)
    error_log("Discord Webhook Response: " . $response);
} else {
    // If no data was received, log an error
    error_log("No data received from Roblox!");
}
?>
