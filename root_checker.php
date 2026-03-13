<?php
$files = scandir('./'); // Current folder (Root)

echo "<h2>Customer Panel File Health</h2>";
echo "<table border='1' cellpadding='10'>
        <tr><th>File Name</th><th>Database Connected?</th><th>Status</th></tr>";

foreach($files as $file) {
    // Sirf .php files check karein, folders nahi
    if(pathinfo($file, PATHINFO_EXTENSION) == 'php') {
        $content = file_get_contents($file);
        
        // Check 1: Kya database use ho raha hai?
        $has_db = (strpos($content, 'db.php') !== false) ? "✅ Yes" : "❌ No";
        
        // Check 2: Kya ye file active hai?
        // Agar file 1KB se choti hai aur db se nahi judi, toh wo kachra ho sakti hai
        $status = (filesize($file) > 100 && strpos($content, 'db.php') !== false) ? "Active" : "Potential Junk/Old";

        echo "<tr>
                <td>$file</td>
                <td>$has_db</td>
                <td>$status</td>
              </tr>";
    }
}
echo "</table>";
?>
