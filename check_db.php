<?php
// 1. Error reporting on taaki sab dikhe
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once('db.php');

echo "<div style='font-family:sans-serif; padding:30px; background:#f4f7f6; min-height:100vh;'>";
echo "<h1 style='color:#0f172a;'>🔍 Database Scanner (Vexro Store)</h1>";
echo "<p style='color:#64748b;'>Ye page aapki database tables ko scan kar raha hai...</p><hr>";

try {
    // Sabse pehle 'orders' table ko scan karte hain
    $tableName = 'orders'; 
    $check = $conn->query("SHOW TABLES LIKE '$tableName'");

    if($check->rowCount() > 0) {
        echo "<h2 style='color:#2563eb;'>✅ '$tableName' Table Mil Gayi!</h2>";
        echo "<p>Is table ke andar ye sab columns hain:</p>";
        
        $q = $conn->query("DESCRIBE $tableName");
        echo "<table border='1' cellpadding='10' style='border-collapse:collapse; background:white; width:100%; max-width:600px;'>";
        echo "<tr style='background:#0f172a; color:white;'><th>Column Name (Heading)</th><th>Data Type</th></tr>";
        
        while($row = $q->fetch(PDO::FETCH_ASSOC)) {
            $colName = $row['Field'];
            // Highlight karna agar phone jaisa kuch mile
            $style = "";
            if(strpos($colName, 'phone') !== false || strpos($colName, 'mobile') !== false || strpos($colName, 'user') !== false) {
                $style = "style='background:#ffffd0; font-weight:bold; color:red;'";
            }
            echo "<tr $style><td>" . $colName . "</td><td>" . $row['Type'] . "</td></tr>";
        }
        echo "</table>";

        // Ek sample data bhi dekh lete hain taaki confirm ho jaye
        echo "<h3>📸 Latest Order Sample Data:</h3>";
        $sample = $conn->query("SELECT * FROM $tableName ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        if($sample) {
            echo "<pre style='background:#e2e8f0; padding:15px; border-radius:10px;'>";
            print_r($sample);
            echo "</pre>";
        } else {
            echo "<p style='color:orange;'>Table mil gayi par usmein koi order (data) nahi hai.</p>";
        }

    } else {
        echo "<h2 style='color:red;'>❌ Error: '$tableName' naam ki table nahi mili!</h2>";
        echo "<p>Aapke database mein ye sab tables hain:</p><ul>";
        $tables = $conn->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        foreach($tables as $t) { echo "<li>$t</li>"; }
        echo "</ul>";
    }

} catch (Exception $e) {
    echo "<h2 style='color:red;'>💥 Connection Error:</h2>" . $e->getMessage();
}

echo "</div>";
?>
