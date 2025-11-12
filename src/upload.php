<?php
// Helpers
require_once 'utils.php';

/**
 * Calculates the number of overlapping days between two time periods.
 *
 * @param array $period1
 * @param array $period2
 * @return int
 */
function calculateOverlap($period1, $period2)
{
    $start1 = createDateTime($period1['from']);
    $end1 = createDateTime($period1['to']);
    $start2 = createDateTime($period2['from']);
    $end2 = createDateTime($period2['to']);

    $overlapStart = max($start1, $start2);
    $overlapEnd = min($end1, $end2);

    if ($overlapStart > $overlapEnd) {
        return 0;
    }

    $diff = $overlapEnd->diff($overlapStart);
    return $diff->days + 1;
}

/**
 * Parses the uploaded CSV file and structures the data by project.
 *
 * @param string $filePath
 * @return array
 */
function parseCsvData($filePath)
{
    $projects = [];
    if (($handle = fopen($filePath, "r")) !== FALSE) {
        while (($data = fgetcsv($handle, 1000, ",", '"', "\\")) !== FALSE) {
            // Basic validation for row data
            if (count($data) < 4) continue;

            $employeeID = trim($data[0]);
            $projectID = trim($data[1]);
            $dateFrom = parseDate(trim($data[2]));
            $dateTo = parseDate(trim($data[3]));

            // Skip row if employee or project id is missing
            if (empty($employeeID) || empty($projectID)) {
                continue;
            }

            if (!isset($projects[$projectID])) {
                $projects[$projectID] = [];
            }

            $projects[$projectID][] = [
                'employeeID' => $employeeID,
                'from' => $dateFrom,
                'to' => $dateTo
            ];
        }
        fclose($handle);
    }
    return $projects;
}

/**
 * Processes all pairs of employees for a single project.
 */
function processProjectPairs(array $employees, string $projectID): array
{
    $projectResults = [];
    for ($i = 0; $i < count($employees); $i++) {
        for ($j = $i + 1; $j < count($employees); $j++) {
            $employee1 = $employees[$i];
            $employee2 = $employees[$j];

            $overlap = calculateOverlap($employee1, $employee2);

            if ($overlap > 0) {
                $projectResults[] = [
                    'employee1' => $employee1['employeeID'],
                    'employee2' => $employee2['employeeID'],
                    'projectID' => $projectID,
                    'days' => $overlap,
                ];
            }
        }
    }
    return $projectResults;
}

/**
 * Aggregates overlap data across all projects.
 */
function calculatePairOverlaps(array $projects, string $calculationType): array
{
    $totalPairs = [];
    $allProjectPairs = [];

    foreach ($projects as $projectID => $employees) {
        $projectPairs = processProjectPairs($employees, $projectID);
        $allProjectPairs = array_merge($allProjectPairs, $projectPairs);
    }

    foreach ($allProjectPairs as $pairInfo) {
        $pairKey = $pairInfo['employee1'] < $pairInfo['employee2']
            ? $pairInfo['employee1'] . '-' . $pairInfo['employee2']
            : $pairInfo['employee2'] . '-' . $pairInfo['employee1'];

        if (!isset($totalPairs[$pairKey])) {
            $totalPairs[$pairKey] = 0;
        }
        $totalPairs[$pairKey] += $pairInfo['days'];
    }
    
    // Calculation type longest or shortest.
    $resultKey = null;
    if ($calculationType === 'longest') {
        if (!empty($totalPairs)) {
            arsort($totalPairs);
            $resultKey = key($totalPairs);
        }
    } else {
        $workingPairs = array_filter($totalPairs, fn($days) => $days > 0);
        if (!empty($workingPairs)) {
            asort($workingPairs);
            $resultKey = key($workingPairs);
        }
    }

    if ($resultKey === null) {
        return ['result' => null, 'details' => []];
    }

    list($employee1, $employee2) = explode('-', $resultKey);
    $resultData = [
        'employee1' => $employee1,
        'employee2' => $employee2,
        'days' => $totalPairs[$resultKey],
    ];

    return ['result' => $resultData, 'details' => $allProjectPairs];
}

// Main function to handle the entire file upload and processing logic
function handleFileUpload()
{
    if (!isset($_FILES['csvFile'])) {
        redirectWithError('no_file_uploaded');
    }

    $file = $_FILES['csvFile'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        redirectWithError('upload_failed');
    }

    $fileType = mime_content_type($file['tmp_name']);
    if ($fileType !== 'text/csv' && $fileType !== 'application/vnd.ms-excel') {
        redirectWithError('invalid_file_type');
    }

    // Process the file
    $projectsData = parseCsvData($file['tmp_name']);
    if (empty($projectsData)) {
        redirectWithError('empty_or_invalid_data');
    }

    $calculationType = $_POST['calculation_type'] ?? 'longest';
    $results = calculatePairOverlaps($projectsData, $calculationType);

    // Store results in session and redirect
    session_start();
    $_SESSION['result'] = $results['result'];
    $_SESSION['projectPairs'] = $results['details'];
    $_SESSION['calculation_type'] = $calculationType;
    header('Location: result.php');
    exit;
}

// Main script logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csvFile'])) {
    handleFileUpload();
} else {
    redirectWithError('invalid_request_method');
}
