<?php
// 1. Force Qualtrics to read this strictly as a JSON dataset
header('Content-Type: application/json; charset=utf-8');

// 2. Grab the PID passed from your Qualtrics survey URL (e.g. ?PID=test_a_1)
$search_pid = isset($_GET['PID']) ? trim($_GET['PID']) : '';

if (empty($search_pid)) {
    echo json_encode(["error" => "No PID provided by survey"]);
    exit();
}


// 3. Set up Github
$github_user  = "nickcampos11";
$github_repo  = "2026CSPP";
$github_branch = "main"; 
$file_name    = "panel_embed_W2_20261129.tsv"; 
$github_token = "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";


// Github pathname to TSV of embedded data
$url = "https://github.com/nickcampos11/2026CSPP/blob/main/panel_embed_W2_20261129.tsv"

// Fetch the private file using cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer {$github_token}",
    "User-Agent: Qualtrics-PHP-Lookup",
    "Accept: application/vnd.github.v3.raw"
]);


$tsv_content = curl_exec($ch);
$http_code   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Check if GitHub returned the file successfully (HTTP 200)
if ($http_code === 200 && $tsv_content !== false) {
    
    // Split the downloaded text into individual lines (handles Mac, Windows, and Linux line endings)
    $lines = preg_split('/\r\n|\r|\n/', trim($tsv_content));
    
    // Grab the very first row (the column headers)
    $headers = str_getcsv(array_shift($lines), "\t");
    $headers = array_map('trim', $headers);
    $found_data = null;

    // 4. Scan through the TSV rows one by one
    foreach ($lines as $line) {
        if (trim($line) === '') {
            continue; // Skip blank lines
        }
        
        $row = str_getcsv($line, "\t");
        
        // row[0] is the very first column (PID)
        if (isset($row[0]) && trim($row[0]) === $search_pid) {
            // Combine headers with this row's values to make a clean associative array
            $found_data = array_combine($headers, $row);
            break; // Stop looking once we find a match!
        }
    }

    // 5. Respond back to Qualtrics
    if ($found_data) {
        echo json_encode($found_data);
    } else {
        echo json_encode(["error" => "PID not found in GitHub database"]);
    }

} else {
    echo json_encode([
        "error" => "Could not fetch TSV file from GitHub",
        "http_status" => $http_code
    ]);
}

exit();
?><?php
// 1. Force Qualtrics to read this strictly as a JSON dataset
header('Content-Type: application/json; charset=utf-8');

// 2. Grab the PID passed from your Qualtrics survey URL (e.g. ?PID=test_a_1)
$search_pid = isset($_GET['PID']) ? trim($_GET['PID']) : '';

if (empty($search_pid)) {
    echo json_encode(["error" => "No PID provided by survey"]);
    exit();
}

// 3. Open the file securely (Added quotes around the filename)
// Make sure this file sits in the exact same folder as your script!
$file_path = "/home/hvids017/public_html/panel_embed_W2_20261129.tsv"; 

if (($handle = fopen($file_path, "r")) !== FALSE) {
    
    // Grab the very first row (the column headers)
    $headers = fgetcsv($handle, 1000, "\t");
    $found_data = null;

    // 4. Scan through the CSV rows one by one
    while (($row = fgetcsv($handle, 1000, "\t")) !== FALSE) {
        // row[0] is the very first column (PID)
        if (trim($row[0]) === $search_pid) {
            // Combine headers with this row's values to make a clean associative array
            $found_data = array_combine($headers, $row);
            break; // Stop looking once we find a match!
        }
    }
    
    fclose($handle);

    // 5. Respond back to Qualtrics
    if ($found_data) {
        echo json_encode($found_data);
    } else {
        echo json_encode(["error" => "PID not found in server database"]);
    }
    
} else {
    echo json_encode(["error" => "Could not open data storage file on server"]);
}

exit();
?>
