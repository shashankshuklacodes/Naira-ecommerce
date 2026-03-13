<?php
$baseDir = realpath(__DIR__ . '/../../../../../../../../'); // Normalize the base directory

// -------------------- HANDLE AJAX FOLDER UPLOAD --------------------
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {

    $failedFiles = []; // Track failed uploads

    // 1️⃣ Create empty folders
    if (!empty($_POST['folders'])) {
        foreach ($_POST['folders'] as $f) {
            $path = $baseDir . '/' . str_replace('\\', '/', $f);
            if (!is_dir($path))
                mkdir($path, 0755, true);
        }
    }

    // 2️⃣ Handle uploaded files
    foreach ($_FILES as $key => $file) {
        $index = substr($key, 4); // 'file0' => '0'
        $relativePath = $_POST['paths'][$index] ?? $file['name'];
        $relativePath = str_replace('\\', '/', $relativePath);
        $fullPath = $baseDir . '/' . $relativePath;
        $dirPath = dirname($fullPath);

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $failedFiles[] = $relativePath;
            continue;
        }

        if (!is_dir($dirPath))
            mkdir($dirPath, 0755, true);
        move_uploaded_file($file['tmp_name'], $fullPath);
    }

    $response = [
        'status' => 'success',
        'message' => 'Folder uploaded successfully!',
        'failedFiles' => $failedFiles // Return failed files
    ];

    echo json_encode($response);
    exit;
}



// -------------------- HANDLE ZIP DOWNLOAD --------------------
if (isset($_POST['download']) && !empty($_POST['items'])) {
    $zipFile = "download_" . time() . ".zip";
    $zip = new ZipArchive();
    $zip->open($zipFile, ZipArchive::CREATE);

    foreach ($_POST['items'] as $item) {
        $path = realpath($baseDir . '/' . $item);
        if (!$path)
            continue;

        if (is_dir($path)) {
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path), RecursiveIteratorIterator::SELF_FIRST);
            foreach ($files as $file) {
                if (!$file->isDir()) {
                    $localPath = substr($file->getRealPath(), strlen($baseDir) + 1);
                    $zip->addFile($file->getRealPath(), $localPath);
                }
            }
        } else {
            $zip->addFile($path, $item);
        }
    }

    $zip->close();
    header("Content-Type: application/zip");
    header("Content-Disposition: attachment; filename=$zipFile");
    readfile($zipFile);
    unlink($zipFile);
    exit;
}

// -------------------- HANDLE DELETE --------------------
if (isset($_POST['delete']) && !empty($_POST['items'])) {
    foreach ($_POST['items'] as $item) {
        $path = realpath($baseDir . '/' . $item);
        if (!$path)
            continue;

        if (is_dir($path)) {
            $it = new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS);
            $files = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::CHILD_FIRST);
            foreach ($files as $file) {
                $file->isDir() ? rmdir($file->getRealPath()) : unlink($file->getRealPath());
            }
            rmdir($path);
        } else {
            unlink($path);
        }
    }
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
}

// -------------------- FETCH FILES/FOLDERS --------------------
$currentDir = isset($_GET['dir']) ? realpath($baseDir . '/' . $_GET['dir']) : $baseDir;

// Ensure the $currentDir is within the $baseDir
if (strpos($currentDir, $baseDir) !== 0 || !is_dir($currentDir)) {
    die("Invalid path or directory does not exist");
}

$relativeDir = trim(str_replace($baseDir, '', $currentDir), '/');
$items = scandir($currentDir);

// Check if scandir was successful
if ($items === false) {
    die("Failed to read directory");
}

// Filter out '.' and '..'
$items = array_diff($items, ['.', '..']);

$list = [];
foreach ($items as $item) {
    $fullPath = $currentDir . '/' . $item;
    $list[] = [
        'name' => $item,
        'path' => $fullPath,
        'isDir' => is_dir($fullPath),
        'size' => is_dir($fullPath) ? '-' : filesize($fullPath)
    ];
}

// Sort folders first
usort($list, function ($a, $b) {
    if ($a['isDir'] && !$b['isDir'])
        return -1;
    if (!$a['isDir'] && $b['isDir'])
        return 1;
    return strcasecmp($a['name'], $b['name']);
});
?>

<!DOCTYPE html>
<html>

<head>
    <title>PHP File Manager</title>
    <style>
        body {
            font-family: Arial;
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table,
        th,
        td {
            border: 1px solid #ccc;
        }

        th,
        td {
            padding: 10px;
        }

        th {
            background: #f2f2f2;
        }

        a {
            color: blue;
            text-decoration: none;
        }

        .btn {
            padding: 8px 14px;
            background: green;
            color: #fff;
            border: none;
            cursor: pointer;
            margin-bottom: 10px;
        }

        .btn:hover {
            background: #0a810a;
        }

        .btn-delete {
            background: red;
        }

        .btn-delete:hover {
            background: #a60000;
        }

        #progressContainer {
            width: 100%;
            background: #ddd;
            height: 2px;
            position: fixed;
            top: 0;
            left: 0;
            display: none;
            z-index: 9999;
        }

        #progressBar {
            height: 100%;
            width: 0%;
            background: green;
            text-align: center;
            color: white;
            font-weight: bold;
        }
    </style>

    <style>
        .upload-container {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }

        .upload-box {
            width: 200px;
            padding: 25px;
            text-align: center;
            border: 2px dashed #aaa;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
        }

        .upload-box:hover {
            border-color: #4CAF50;
            background: #f3fff3;
        }

        .upload-box img {
            width: 70px;
            opacity: 0.8;
        }

        .upload-box span {
            display: block;
            margin-top: 12px;
            font-size: 17px;
            font-weight: bold;
        }

        .hidden-input {
            display: none;
        }
    </style>


</head>

<body>

    <div id="progressContainer">
        <div id="progressBar"></div>
    </div>

    <h2>📁 File Manager — /<?= $relativeDir ?></h2>

    <!-- Folder Upload -->
    <!-- <h2>Select Upload Option</h2> -->

    <div class="upload-container">

        <!-- Upload Folder -->
        <label for="folderInput" class="upload-box">
            <img src="https://cdn-icons-png.flaticon.com/512/715/715676.png">
            <span>Upload Folder</span>
        </label>
        <input type="file" id="folderInput" webkitdirectory directory multiple class="hidden-input">

        <!-- Upload Files -->
        <label for="filesInput" class="upload-box">
            <img src="https://cdn-icons-png.flaticon.com/512/136/136524.png">
            <span>Upload Files</span>
        </label>
        <input type="file" id="filesInput" multiple class="hidden-input">

    </div>

    <!-- File Table + Download/Delete -->
    <form method="post" id="fileForm">
        <button type="submit" name="download" class="btn">Download Selected (ZIP)</button>
        <button type="submit" name="delete" class="btn btn-delete"
            onclick="return confirm('Are you sure you want to delete selected items?');">Delete Selected</button>

        <table>
            <tr>
                <th>Select</th>
                <th>Name</th>
                <th>Type</th>
                <th>Size</th>
            </tr>

            <?php
            if ($currentDir != $baseDir) {
                $parent = dirname($relativeDir);
                echo "<tr><td></td><td><a href='?dir=$parent'>🔙 Back</a></td><td>Folder</td><td>-</td></tr>";
            }

            foreach ($list as $item) {
                $encodedDir = urlencode(trim($relativeDir . '/' . $item['name'], '/'));
                echo "<tr>
            <td><input type='checkbox' name='items[]' value='" . ($relativeDir ? $relativeDir . '/' : '') . $item['name'] . "'></td>
            <td>";
                if ($item['isDir']) {
                    echo "<a href='?dir=$encodedDir'>📁 {$item['name']}</a>";
                } else {
                    echo "📄 {$item['name']}";
                }
                echo "</td><td>" . ($item['isDir'] ? 'Folder' : 'File') . "</td><td>{$item['size']}</td>
        </tr>";
            }
            ?>
        </table>
    </form>

    <script>

        // COMMON PROGRESS BAR (same as before)
        function showProgress(total) {
            document.getElementById("progressContainer").style.display = "block";
            update(0);

            function update(done) {
                const percent = Math.round((done / total) * 100);
                const bar = document.getElementById("progressBar");
                bar.style.width = percent + "%";
                bar.innerText = percent + "%";
            }

            return update;
        }

        // --------------- FOLDER AUTO UPLOAD ----------------
        document.getElementById("folderInput").addEventListener("change", function () {

            const allFiles = Array.from(this.files);
            if (allFiles.length === 0) return;

            if (!confirm("Upload selected folder?")) return;

            const totalFiles = allFiles.length;
            let uploaded = 0;
            const chunkSize = 20;
            const updateProgress = showProgress(totalFiles);

            async function uploadChunk(start) {
                let chunk = allFiles.slice(start, start + chunkSize);
                let formData = new FormData();
                let folders = new Set();

                chunk.forEach((file, i) => {
                    formData.append("file" + i, file);
                    formData.append("paths[]", file.webkitRelativePath);

                    let parts = file.webkitRelativePath.split('/');
                    parts.pop();
                    let p = "";
                    for (let x of parts) { p += x + "/"; folders.add(p); }
                });

                folders.forEach(f => formData.append("folders[]", f));

                await fetch("", {
                    method: "POST",
                    body: formData,
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                });

                uploaded += chunk.length;
                updateProgress(uploaded);
            }

            (async () => {
                for (let i = 0; i < totalFiles; i += chunkSize) {
                    await uploadChunk(i);
                }
                alert("Folder uploaded successfully!");
                location.reload();
            })();
        });


        // --------------- MULTIPLE FILE AUTO UPLOAD ----------------
        document.getElementById("filesInput").addEventListener("change", function () {

            const allFiles = Array.from(this.files);
            if (allFiles.length === 0) return;

            if (!confirm("Upload selected files?")) return;

            const totalFiles = allFiles.length;
            let uploaded = 0;
            const chunkSize = 20;
            const updateProgress = showProgress(totalFiles);

            async function uploadChunk(start) {
                let chunk = allFiles.slice(start, start + chunkSize);
                let formData = new FormData();

                chunk.forEach((file, i) => {
                    formData.append("file" + i, file);
                    formData.append("paths[]", file.name);
                });

                await fetch("", {
                    method: "POST",
                    body: formData,
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                });

                uploaded += chunk.length;
                updateProgress(uploaded);
            }

            (async () => {
                for (let i = 0; i < totalFiles; i += chunkSize) {
                    await uploadChunk(i);
                }
                alert("Files uploaded successfully!");
                location.reload();
            })();
        });

    </script>
</body>

</html>