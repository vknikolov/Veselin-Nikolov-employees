<?php
session_start();
$result = $_SESSION['result'] ?? null;
$projectPairs = $_SESSION['projectPairs'] ?? [];
$calculationType = $_SESSION['calculation_type'] ?? 'longest';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Pair Results</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <div class="container">
        <?php if ($result): ?>
            <h1>Result: <?= ucfirst($calculationType) ?> Collaboration</h1>
            <p>The pair of employees who have worked together for the <strong><?= $calculationType ?></strong> period is:
                <span class="highlight">
                    <strong>Employee <?= htmlspecialchars($result['employee1']) ?></strong>
                </span>
                and
                <span class="highlight">
                    <strong>Employee <?= htmlspecialchars($result['employee2']) ?></strong>.
                </span>
            </p>
            <p>They have worked together for a total of
                <span class="highlight">
                    <strong><?= htmlspecialchars($result['days']) ?></strong>
                </span>
                days.
            </p>

            <h2>Common Projects</h2>
            <table>
                <thead>
                    <tr>
                        <th>Employee ID #1</th>
                        <th>Employee ID #2</th>
                        <th>Project ID</th>
                        <th>Days Worked</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projectPairs as $pair): ?>
                        <?php if (
                            ($pair['employee1'] == $result['employee1'] && $pair['employee2'] == $result['employee2']) ||
                            ($pair['employee1'] == $result['employee2'] && $pair['employee2'] == $result['employee1'])
                        ):
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($pair['employee1']) ?></td>
                                <td><?= htmlspecialchars($pair['employee2']) ?></td>
                                <td><?= htmlspecialchars($pair['projectID']) ?></td>
                                <td><?= htmlspecialchars($pair['days']) ?></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <br>
            <a href="index.php">Try another file</a>

        <?php else: ?>
            <h1>No overlapping work found.</h1>
            <a href="index.php">Try another file</a>
        <?php endif; ?>
    </div>
</body>

</html>