<?php

require_once __DIR__ . '/../../config/database.php';

$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

$svgWidth = 1200;
$svgHeight = 2000; // You can increase dynamically if needed
$y = 20;

$returnToAdmin  = isset($_GET['return']) && $_GET['return'] == '1';

// Start SVG
$svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $svgWidth . '" height="' . $svgHeight . '">';

// Loop through tables
foreach ($tables as $table) {
    // Table name
    $svg .= "<text x='10' y='$y' font-family='monospace' font-size='14' font-weight='bold'>Table: $table</text>";
    $y += 20;

    // Fetch table rows
    $stmt = $pdo->query("SELECT * FROM `$table`");
    $rows = $stmt->fetchAll();

    if (count($rows) === 0) {
        $svg .= "<text x='20' y='$y' font-family='monospace' font-size='12'>-- Empty table --</text>";
        $y += 15;
        continue;
    }

    // Add rows as JSON text
    foreach ($rows as $row) {
        $line = htmlspecialchars(json_encode($row)); // Encode row as JSON
        $svg .= "<text x='20' y='$y' font-family='monospace' font-size='12'>$line</text>";
        $y += 15;

        // Adjust height if needed
        if ($y > $svgHeight - 20) {
            $svgHeight += 1000; // Increase SVG height dynamically
        }
    }
    $y += 10;
}

// Close SVG
$svg .= '</svg>';

// Generate filename with datetime
$filename = '../public/respaldos/respaldo_' . date('Y-m-d_H-i-s') . '.svg';

// Example usage
file_put_contents($filename, $svg);

$lastBackupFile = 'save.php';
$lastBackupDate = date('Y-m-d');

$phpContent = "<?php\n";
$phpContent .= "\$lastBackup = '" . $lastBackupDate . "';\n?>";


file_put_contents($lastBackupFile, $phpContent);

echo "SVG backup created successfully: $filename";
if ($returnToAdmin) {
    header('Location: /optometria-inventario/public/index.php?view=admin');
} else {
    header('Location: /optometria-inventario/public/index.php?view=dashboard');
}
exit;
?>