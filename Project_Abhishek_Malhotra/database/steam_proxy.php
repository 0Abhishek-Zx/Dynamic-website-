<?php
header('Content-Type: application/json');

// Check for 'query' parameter
if (!isset($_GET['query']) || empty(trim($_GET['query']))) {
    echo json_encode(['error' => 'Missing query parameter']);
    exit;
}

$query = urlencode(trim($_GET['query']));

//  AppID from Steam Search
$searchUrl = "https://steamcommunity.com/actions/SearchApps/$query";
$searchJson = @file_get_contents($searchUrl);

if ($searchJson === false) {
    echo json_encode(['error' => 'Failed to fetch search results']);
    exit;
}

$searchResults = json_decode($searchJson, true);

if (empty($searchResults)) {
    echo json_encode(['error' => 'No games found']);
    exit;
}

$appid = $searchResults[0]['appid'] ?? null;

if (!$appid) {
    echo json_encode(['error' => 'AppID not found']);
    exit;
}

// 2. Fetch game details
$detailsUrl = "https://store.steampowered.com/api/appdetails?appids=$appid";
$detailsJson = @file_get_contents($detailsUrl);

if ($detailsJson === false) {
    echo json_encode(['error' => 'Failed to fetch game details']);
    exit;
}

$details = json_decode($detailsJson, true);

if (!isset($details[$appid]['success']) || !$details[$appid]['success']) {
    echo json_encode(['error' => 'Failed to load game details']);
    exit;
}

$data = $details[$appid]['data'];

// Clean data helper
// Recursively cleans the input data by replacing any escaped forward slashes ('\/') with regular slashes ('/')
//  if $data is an array, it calls cleanData on each element 
// and if  $data is a string, it replaces all occurrences of '\/' with '/'
// else , it returns $data unchanged
function cleanData($data) {
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $data[$key] = cleanData($value);
        }
        return $data;
    } elseif (is_string($data)) {
        return str_replace('\\/', '/', $data);
    }
    return $data;
}

// Setting $releaseYear as an empty string
$releaseYear = '';

// If the release date exists in the data, extract the year (a 4-digit number) using a regular expression
if (!empty($data['release_date']['date'])) {
    $dateString = $data['release_date']['date'];
    if (preg_match('/\b\d{4}\b/', $dateString, $matches)) {
        // Store the matched year (e.g., "2020") in $releaseYear
        $releaseYear = $matches[0];
    }
}
$responseData = [
    'appid' => $appid,
    'name' => $data['name'] ?? '',
    'genres' => array_column($data['genres'] ?? [], 'description'),
    'image' => $data['header_image'] ?? '',
    'release_year' => $releaseYear
];

// Clean and output
$cleanedData = cleanData($responseData);
echo json_encode($cleanedData);
exit;
