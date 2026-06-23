<?php
// Execute the ls command and capture output
$output = shell_exec('ls -la');

// Display in h1 tag
echo "<h1>" . htmlspecialchars($output) . "</h1>";
?>
