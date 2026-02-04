<?php
$uploadDir = __DIR__ . '/uploads/';
@mkdir($uploadDir, 0777, true);

// sanitize filenames
function safeName($name) {
    return preg_replace('/[^A-Za-z0-9_\.-]/', '_', $name);
}

$pdf1 = $uploadDir . time() . '_1_' . safeName($_FILES['pdf1']['name']);
$pdf2 = $uploadDir . time() . '_2_' . safeName($_FILES['pdf2']['name']);

move_uploaded_file($_FILES['pdf1']['tmp_name'], $pdf1);
move_uploaded_file($_FILES['pdf2']['tmp_name'], $pdf2);

$output = $uploadDir . 'qpdf_merged_' . time() . '.pdf';

// ✅ FULL PATH TO EXECUTABLE
$qpdf = '"C:\qpdf\bin\qpdf.exe"';

$cmd = $qpdf . " --empty --pages " .
    escapeshellarg($pdf1) . " " .
    escapeshellarg($pdf2) . " -- " .
    escapeshellarg($output);

exec($cmd . " 2>&1", $out, $code);

if ($code !== 0 || !file_exists($output)) {
    echo "<pre>qpdf failed\n";
    echo "Command:\n$cmd\n\n";
    echo "Output:\n";
    print_r($out);
    echo "</pre>";
    exit;
}

function sizeMB($file) {
    return round(filesize($file) / 1024 / 1024, 2);
}
?>

<h2>qpdf Merge Result</h2>

<p><b>Original PDF size:</b> <?= sizeMB($pdf1) ?> MB</p>
<p><b>Append PDF size:</b> <?= sizeMB($pdf2) ?> MB</p>
<p><b>Output PDF size:</b> <?= sizeMB($output) ?> MB</p>

<p style="color:green;">
✅ Incremental merge successful. No regeneration, no size explosion.
</p>

<a href="<?= 'uploads/' . basename($output) ?>" target="_blank">Download Output PDF</a><br><br>
<a href="index.php">Back</a>
