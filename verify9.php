<?php
// CORS: allow listed origins
$allowed_origins = [
    'https://fasfvdxgr.pages.dev',
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin");
} else {
    header("Access-Control-Allow-Origin: " . $allowed_origins[0]);
}
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Extract username from URL
$username = $_GET['username'] ?? '';
if (!$username) {
    http_response_code(400);
    header("Content-Type: text/plain");
    echo "Missing username";
    exit;
}

$variables = json_encode(["screen_name" => $username]);
$features = json_encode([
    "responsive_web_grok_bio_auto_translation_is_enabled" => false,
    "hidden_profile_subscriptions_enabled" => true,
    "payments_enabled" => false,
    "profile_label_improvements_pcf_label_in_post_enabled" => true,
    "rweb_tipjar_consumption_enabled" => true,
    "verified_phone_label_enabled" => true,
    "subscriptions_verification_info_is_identity_verified_enabled" => true,
    "subscriptions_verification_info_verified_since_enabled" => true,
    "highlights_tweets_tab_ui_enabled" => true,
    "responsive_web_twitter_article_notes_tab_enabled" => true,
    "subscriptions_feature_can_gift_premium" => true,
    "creator_subscriptions_tweet_preview_api_enabled" => true,
    "responsive_web_graphql_skip_user_profile_image_extensions_enabled" => false,
    "responsive_web_graphql_timeline_navigation_enabled" => true
]);
$fieldToggles = json_encode(["withAuxiliaryUserLabels" => true]);

$url = "https://x.com/i/api/graphql/jUKA--0QkqGIFhmfRZdWrQ/UserByScreenName?" .
    "variables=" . urlencode($variables) .
    "&features=" . urlencode($features) .
    "&fieldToggles=" . urlencode($fieldToggles);

$headers = [
    "authorization: Bearer AAAAAAAAAAAAAAAAAAAAANRILgAAAAAAnNwIzUejRCOuH5E6I8xnZz4puTs=1Zv7ttfk8LF81IUq16cHjhLTvJu4FA33AGWWjCpTnA",
    "x-csrf-token: 80535ca17235d3dba7f053bf96f01d469b8ab536fb2ddbf2f7b3842d3dc304e3f4c606f5ffa76b198b07d5dc14d96c040dc6bffc240813ee586b00418bac1d109a2310eb6b2d06cbd77e05459e45eec8",
    "cookie: auth_token=592968c91fbcbc0da9d83de4810116c3701c7310; ct0=80535ca17235d3dba7f053bf96f01d469b8ab536fb2ddbf2f7b3842d3dc304e3f4c606f5ffa76b198b07d5dc14d96c040dc6bffc240813ee586b00418bac1d109a2310eb6b2d06cbd77e05459e45eec8;",
    "x-twitter-auth-type: OAuth2Session",
    "x-twitter-active-user: yes",
    "x-twitter-client-language: en",
    "user-agent: Mozilla/5.0"
];

// cURL request to Twitter
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

header("Content-Type: text/plain");

if ($http_code !== 200) {
    http_response_code(500);
    echo "Failed to fetch user data";
    exit;
}

$data = json_decode($response, true);
$result = $data['data']['user']['result'] ?? null;

$name = $result['core']['name'] ?? "Unknown";
$verifiedType = $result['verification']['verified_type'] ?? null;
$isBlue = $result['is_blue_verified'] ?? false;

$secondLine = "None";
if ($verifiedType === "Business") {
    $secondLine = "Business";
} elseif ($isBlue === true) {
    $secondLine = "Blue";
}

echo "$name\n$secondLine";
