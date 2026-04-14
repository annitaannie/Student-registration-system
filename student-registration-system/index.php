<?php
/**
 * Simple Redirect Index File
 * Directly redirects to the public registration form
 */

// Set response headers
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Check if the file exists before redirecting
if (file_exists('public/index.html')) {
    // Permanent redirect (301) - Use 302 for temporary
    header('Location: public/index.html', true, 301);
} else {
    // If public/index.html doesn't exist, show error
    die('<h1>Error: Registration form not found</h1>
        <p>The public/index.html file is missing.</p>
        <p>Please check your installation or run setup-database.php first.</p>');
}

// Ensure no further output
exit();
?>