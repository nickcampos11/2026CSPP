<?php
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
