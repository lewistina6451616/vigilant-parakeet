<?php
// CORS handling
$allowed_origins = [
    'https://fasfvdxgr.pages.dev',
];
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
header("Access-Control-Allow-Origin: " . (in_array($origin, $allowed_origins) ? $origin : $allowed_origins[0]));
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Get username
$username = $_GET['username'] ?? '';
if (!$username) {
    http_response_code(400);
    header("Content-Type: text/plain");
    echo "Username missing in query";
    exit;
}

// Prepare headers
$headers = [
    "authorization: Bearer AAAAAAAAAAAAAAAAAAAAANRILgAAAAAAnNwIzUejRCOuH5E6I8xnZz4puTs=1Zv7ttfk8LF81IUq16cHjhLTvJu4FA33AGWWjCpTnA",
    "x-csrf-token: 80535ca17235d3dba7f053bf96f01d469b8ab536fb2ddbf2f7b3842d3dc304e3f4c606f5ffa76b198b07d5dc14d96c040dc6bffc240813ee586b00418bac1d109a2310eb6b2d06cbd77e05459e45eec8",
    "cookie: auth_token=592968c91fbcbc0da9d83de4810116c3701c7310; ct0=80535ca17235d3dba7f053bf96f01d469b8ab536fb2ddbf2f7b3842d3dc304e3f4c606f5ffa76b198b07d5dc14d96c040dc6bffc240813ee586b00418bac1d109a2310eb6b2d06cbd77e05459e45eec8",
    "user-agent: Mozilla/5.0"
];

// 1. Get rest_id
$userVariables = urlencode(json_encode(["screen_name" => $username]));
$userFeatures = urlencode(json_encode([
    "responsive_web_grok_bio_auto_translation_is_enabled" => false,
    "hidden_profile_subscriptions_enabled" => true,
    "payments_enabled" => false,
    "profile_label_improvements_pcf_label_in_post_enabled" => true,
    "rweb_tipjar_consumption_enabled" => true,
    "verified_phone_label_enabled" => false,
    "subscriptions_verification_info_is_identity_verified_enabled" => true,
    "subscriptions_verification_info_verified_since_enabled" => true,
    "highlights_tweets_tab_ui_enabled" => true,
    "responsive_web_twitter_article_notes_tab_enabled" => true,
    "subscriptions_feature_can_gift_premium" => true,
    "creator_subscriptions_tweet_preview_api_enabled" => true,
    "responsive_web_graphql_skip_user_profile_image_extensions_enabled" => false,
    "responsive_web_graphql_timeline_navigation_enabled" => true
]));
$userFieldToggles = urlencode(json_encode(["withAuxiliaryUserLabels" => true]));
$userUrl = "https://x.com/i/api/graphql/jUKA--0QkqGIFhmfRZdWrQ/UserByScreenName?variables=$userVariables&features=$userFeatures&fieldToggles=$userFieldToggles";

$ch = curl_init($userUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
$userResponse = curl_exec($ch);
curl_close($ch);
$userJson = json_decode($userResponse, true);
$restId = $userJson['data']['user']['result']['rest_id'] ?? null;

if (!$restId) {
    http_response_code(404);
    header("Content-Type: text/plain");
    echo "rest_id not found for user";
    exit;
}

// 2. Get tweets
$tweetVariables = urlencode(json_encode([
    "userId" => $restId,
    "count" => 20,
    "includePromotedContent" => true,
    "withQuickPromoteEligibilityTweetFields" => true,
    "withVoice" => true
]));
$tweetFeatures = urlencode(json_encode([
    "rweb_video_screen_enabled" => false,
    "payments_enabled" => false,
    "profile_label_improvements_pcf_label_in_post_enabled" => true,
    "rweb_tipjar_consumption_enabled" => true,
    "verified_phone_label_enabled" => false,
    "creator_subscriptions_tweet_preview_api_enabled" => true,
    "responsive_web_graphql_timeline_navigation_enabled" => true,
    "responsive_web_graphql_skip_user_profile_image_extensions_enabled" => false,
    "premium_content_api_read_enabled" => false,
    "communities_web_enable_tweet_community_results_fetch" => true,
    "c9s_tweet_anatomy_moderator_badge_enabled" => true,
    "responsive_web_grok_analyze_button_fetch_trends_enabled" => false,
    "responsive_web_grok_analyze_post_followups_enabled" => true,
    "responsive_web_jetfuel_frame" => false,
    "responsive_web_grok_share_attachment_enabled" => true,
    "articles_preview_enabled" => true,
    "responsive_web_edit_tweet_api_enabled" => true,
    "graphql_is_translatable_rweb_tweet_is_translatable_enabled" => true,
    "view_counts_everywhere_api_enabled" => true,
    "longform_notetweets_consumption_enabled" => true,
    "responsive_web_twitter_article_tweet_consumption_enabled" => true,
    "tweet_awards_web_tipping_enabled" => false,
    "responsive_web_grok_show_grok_translated_post" => false,
    "responsive_web_grok_analysis_button_from_backend" => true,
    "creator_subscriptions_quote_tweet_preview_enabled" => false,
    "freedom_of_speech_not_reach_fetch_enabled" => true,
    "standardized_nudges_misinfo" => true,
    "tweet_with_visibility_results_prefer_gql_limited_actions_policy_enabled" => true,
    "longform_notetweets_rich_text_read_enabled" => true,
    "longform_notetweets_inline_media_enabled" => true,
    "responsive_web_grok_image_annotation_enabled" => true,
    "responsive_web_enhance_cards_enabled" => false
]));
$tweetFieldToggles = urlencode(json_encode(["withArticlePlainText" => false]));

$tweetUrl = "https://x.com/i/api/graphql/fgsimYxdCfQmTI_dtJsTXw/UserTweets?variables=$tweetVariables&features=$tweetFeatures&fieldToggles=$tweetFieldToggles";

$ch = curl_init($tweetUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
$tweetResponse = curl_exec($ch);
curl_close($ch);

$tweetJson = json_decode($tweetResponse, true);
$entries = [];
foreach ($tweetJson['data']['user']['result']['timeline']['timeline']['instructions'] ?? [] as $inst) {
    if ($inst['type'] === 'TimelineAddEntries') {
        $entries = $inst['entries'] ?? [];
        break;
    }
}

function getTweetUrl($entry, $username) {
    $tweet = $entry['content']['itemContent']['tweet_results']['result'] ?? null;
    if ($tweet && isset($tweet['rest_id'])) {
        return "https://x.com/$username/status/" . $tweet['rest_id'];
    }
    return "";
}

$firstTweet = count($entries) > 0 ? getTweetUrl($entries[0], $username) : "";
$thirdTweet = count($entries) > 2 ? getTweetUrl($entries[2], $username) : "";

header("Content-Type: text/plain");
echo "$firstTweet\n$thirdTweet";
