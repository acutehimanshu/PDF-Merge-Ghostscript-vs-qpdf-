<?php
echo "<pre>";
var_dump(function_exists('exec'));
echo "</pre>";
?>
<!DOCTYPE html>
<html>
<head>
    <title>PDF Merge Demo</title>
</head>
<body>
    <h2>PDF Merge Demo</h2>

    <p>
        This demo compares two workflows:
        <ul>
            <li><b>Ghostscript</b> – Full PDF regeneration (size increase risk)</li>
            <li><b>qpdf</b> – Incremental append (safe, version-agnostic)</li>
        </ul>
    </p>

    <hr>

    <h3>Ghostscript Merge (Current Flow)</h3>
    <form action="ghostscript_merge.php" method="post" enctype="multipart/form-data">
        Original PDF: <input type="file" name="pdf1" required><br><br>
        Append PDF: <input type="file" name="pdf2" required><br><br>
        <button type="submit">Merge using Ghostscript</button>
    </form>

    <hr>

    <h3>qpdf Merge (Recommended Flow)</h3>
    <form action="qpdf_merge.php" method="post" enctype="multipart/form-data">
        Original PDF: <input type="file" name="pdf1" required><br><br>
        Append PDF: <input type="file" name="pdf2" required><br><br>
        <button type="submit">Merge using qpdf</button>
    </form>
</body>
</html>
