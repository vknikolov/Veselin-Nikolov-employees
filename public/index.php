<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Pair Project</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <div class="container">
        <h1>Find Employee Pair</h1>
        <p>Select a CSV file to find the pair of employees who have worked together on common projects for the longest or shortest period.</p>
        <form action="handle_upload.php" method="post" enctype="multipart/form-data">
            <div class="upload-section">
                <label for="csvFile">Choose CSV file:</label>
                <input type="file" name="csvFile" id="csvFile" accept=".csv" required>
            </div>

            <div class="options-section">
                <p>What do you want to find?</p>
                <label>
                    <input type="radio" name="calculation_type" value="longest" checked>
                    Longest collaboration
                </label>
                <label>
                    <input type="radio" name="calculation_type" value="shortest">
                    Shortest collaboration
                </label>
            </div>
            <button type="submit">Upload and Analyze</button>
        </form>
    </div>
</body>

</html>