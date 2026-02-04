<?php
$uploadDir = __DIR__ . '/uploads/';
@mkdir($uploadDir, 0777, true);

$pdf1 = $uploadDir . basename($_FILES['pdf1']['name']);
$pdf2 = $uploadDir . basename($_FILES['pdf2']['name']);

move_uploaded_file($_FILES['pdf1']['tmp_name'], $pdf1);
move_uploaded_file($_FILES['pdf2']['tmp_name'], $pdf2);

$output = $uploadDir . 'ghostscript_merged_' . time() . '.pdf';

function safeName($name) {
    return preg_replace('/[^A-Za-z0-9_\.-]/', '_', $name);
}

$pdf1Safe = $uploadDir . time() . '_1_' . safeName($_FILES['pdf1']['name']);
$pdf2Safe = $uploadDir . time() . '_2_' . safeName($_FILES['pdf2']['name']);

rename($pdf1, $pdf1Safe);
rename($pdf2, $pdf2Safe);

$pdf1 = $pdf1Safe;
$pdf2 = $pdf2Safe;


/**
 * Ghostscript merge
 * NOTE:
 * - Forces PDF regeneration
 * - Downgrades PDF version
 * - Re-embeds fonts
 * - Flattens annotations
 * - Can significantly increase file size
 */
$gsExecutable = '"C:\Program Files\gs\gs10.06.0\bin\gswin64c.exe"';

// with this code i am getting 18 to 25MB
// $cmd = $gsExecutable . " -dNOSAFER -sDEVICE=pdfwrite " .
//     "-dCompatibilityLevel=1.4 " .
//     "-dNOPAUSE -dBATCH " .
//     "-dFlattenAnnotations=true -dPreserveAnnots=false " .
//     "-dEmbedAllFonts=true -dCompressFonts=true " .
//     "-sOutputFile=" . escapeshellarg($output) . " " .
//     escapeshellarg($pdf1) . " " .
//     escapeshellarg($pdf2);

// with this code i am getting 18-64 mb;
$cmd = $gsExecutable . " -dNOSAFER -sDEVICE=pdfwrite " .
    "-dCompatibilityLevel=1.4 " .
    '-dPDFSETTINGS=/prepress ' .
    '-dNOPAUSE -dQUIET -dBATCH ' .
    '-dFlattenAnnotations=true -dPreserveAnnots=false ' .
    '-dDownsampleColorImages=false ' .
    '-dDownsampleGrayImages=false ' .
    '-dDownsampleMonoImages=false ' .
    '-dDetectDuplicateImages=true ' .
    "-dEmbedAllFonts=true -dCompressFonts=true " .
    "-sOutputFile=" . escapeshellarg($output) . " " .
    escapeshellarg($pdf1) . " " .
    escapeshellarg($pdf2);

exec($cmd . " 2>&1", $out, $code);

// echo "<pre>";
// echo "CMD:\n$cmd\n\n";
// echo "Exit code: $code\n\n";
// print_r($out);
// echo "</pre>";
// exit;


if ($code !== 0 || !file_exists($output)) {
    echo "<pre>Ghostscript failed:\n";
    print_r($out);
    echo "</pre>";
    exit;
}

function sizeMB($file) {
    return round(filesize($file) / 1024 / 1024, 2);
}
?>

<h2>Ghostscript Merge Result</h2>

<p><b>Original PDF size:</b> <?= sizeMB($pdf1) ?> MB</p>
<p><b>Append PDF size:</b> <?= sizeMB($pdf2) ?> MB</p>
<p><b>Output PDF size:</b> <?= sizeMB($output) ?> MB</p>

<p style="color:red;">
    ⚠️ Notice how the output PDF size is often significantly larger due to full regeneration.
</p>

<a href="<?= 'uploads/' . basename($output) ?>" target="_blank">Download Output PDF</a><br><br>
<a href="index.php">Back</a>
