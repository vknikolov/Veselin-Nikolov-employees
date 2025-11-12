<?php

// Helper function to redirect with an error message
function redirectWithError($errorCode)
{
    header('Location: index.php?error=' . $errorCode);
    exit;
}

/**
 * Parses a date string from various formats into a standard Y-m-d format.
 * Returns null if the date is invalid, empty, or 'NULL'.
 *
 * @param string|null $dateString
 * @return string|null
 */
function parseDate(?string $dateString): ?string
{
    // Return null for empty, null, or 'NULL' strings
    if (empty($dateString) || strtoupper($dateString) === 'NULL') {
        return null;
    }

    // List of common date formats to try
    $formats = [
        'Y-m-d',
        'd-m-Y',
        'm/d/Y',
        'Y/m/d',
        'd.m.Y',
    ];

    foreach ($formats as $format) {
        $date = DateTime::createFromFormat($format, $dateString);
        // Check if the date was parsed correctly and matches the input string
        if ($date && $date->format($format) === $dateString) {
            return $date->format('Y-m-d'); // Return in a standard format
        }
    }

    // If no format matched, the date is invalid
    return null;
}


/**
 * Creates a DateTime object from a string, or returns current date if string is null.
 *
 * @param string|null $dateString
 * @return DateTime
 */
function createDateTime(?string $dateString): DateTime
{
    return $dateString !== null ? new DateTime($dateString) : new DateTime();
}
