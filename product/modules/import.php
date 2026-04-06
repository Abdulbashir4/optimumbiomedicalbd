<?php
include "../../server_connection.php";

/* ========= SECURITY ========= */
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['import_zip'])) {
    exit("No file uploaded");
}

set_time_limit(0);
ini_set('memory_limit','512M');

$tmpFile = $_FILES['zip_file']['tmp_name'];

$zip = new ZipArchive();

if ($zip->open($tmpFile) !== TRUE) {
    exit("Invalid ZIP file");
}

/* ================= EXTRACT ================= */

$tempDir = "temp_import/";

if (!is_dir($tempDir)) {
    mkdir($tempDir, 0777, true);
}

$zip->extractTo($tempDir);
$zip->close();

/* ================= READ JSON ================= */

$jsonPath = $tempDir . "data.json";

if (!file_exists($jsonPath)) {
    exit("data.json not found");
}

$data = json_decode(file_get_contents($jsonPath), true);

if (!$data || json_last_error() !== JSON_ERROR_NONE) {
    exit("Invalid JSON data");
}

/* =====================================================
   1️⃣ IMPORT CATEGORY
===================================================== */

if (!empty($data['categories'])) {

    foreach ($data['categories'] as $row) {

        $columns = array_keys($row);
        $placeholders = implode(",", array_fill(0, count($columns), "?"));
        $updateFields = implode(",", array_map(fn($col) => "$col=VALUES($col)", $columns));

        $sql = "INSERT INTO categories (" . implode(",", $columns) . ")
                VALUES ($placeholders)
                ON DUPLICATE KEY UPDATE $updateFields";

        $stmt = $conn->prepare($sql);

        $types = str_repeat("s", count($columns));
        $values = array_values($row);

        $stmt->bind_param($types, ...$values);
        $stmt->execute();
    }
}


/* =====================================================
   2️⃣ IMPORT SUBCATEGORY
===================================================== */

if (!empty($data['subcategories'])) {

    foreach ($data['subcategories'] as $row) {

        $columns = array_keys($row);
        $placeholders = implode(",", array_fill(0, count($columns), "?"));
        $updateFields = implode(",", array_map(fn($col) => "$col=VALUES($col)", $columns));

        $sql = "INSERT INTO subcategories (" . implode(",", $columns) . ")
                VALUES ($placeholders)
                ON DUPLICATE KEY UPDATE $updateFields";

        $stmt = $conn->prepare($sql);

        $types = str_repeat("s", count($columns));
        $values = array_values($row);

        $stmt->bind_param($types, ...$values);
        $stmt->execute();
    }
}

/* =====================================================
   3️⃣ IMPORT BRAND
===================================================== */
if (!empty($data['brands'])) {

    foreach ($data['brands'] as $row) {

        $columns = array_keys($row);
        $placeholders = implode(",", array_fill(0, count($columns), "?"));
        $updateFields = implode(",", array_map(fn($col) => "$col=VALUES($col)", $columns));

        $sql = "INSERT INTO brands (" . implode(",", $columns) . ")
                VALUES ($placeholders)
                ON DUPLICATE KEY UPDATE $updateFields";

        $stmt = $conn->prepare($sql);

        $types = str_repeat("s", count($columns));
        $values = array_values($row);

        $stmt->bind_param($types, ...$values);
        $stmt->execute();
    }
}

/* =====================================================
   4️⃣ IMPORT PRODUCT
===================================================== */

if (!empty($data['products'])) {

    foreach ($data['products'] as $row) {

        $columns = array_keys($row);

        $placeholders = implode(",", array_fill(0, count($columns), "?"));
        $updateFields = implode(",", array_map(fn($col) => "$col=VALUES($col)", $columns));

        $sql = "INSERT INTO products (" . implode(",", $columns) . ")
                VALUES ($placeholders)
                ON DUPLICATE KEY UPDATE $updateFields";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            exit("Product Prepare Error: " . $conn->error);
        }

        // Dynamic bind
        $types = "";
        $values = [];

        foreach ($row as $value) {

            if (is_int($value)) {
                $types .= "i";
            } elseif (is_float($value)) {
                $types .= "d";
            } else {
                $types .= "s";
            }

            $values[] = $value;
        }

        $stmt->bind_param($types, ...$values);
        $stmt->execute();
    }
}


/* =====================================================
   5️⃣ MOVE IMAGES
===================================================== */

$productImageFolder = "../../uploads/products/";
$categoryImageFolder = "../../uploads/categories/";

/* Ensure folders exist */
if (!is_dir($productImageFolder)) {
    mkdir($productImageFolder, 0777, true);
}

if (!is_dir($categoryImageFolder)) {
    mkdir($categoryImageFolder, 0777, true);
}

/* Move product main images */
if (is_dir($tempDir . "images/products/")) {

    foreach (glob($tempDir . "images/products/*") as $file) {
        copy($file, $productImageFolder . basename($file));
    }
}

/* Move gallery images */
if (is_dir($tempDir . "images/gallery/")) {

    foreach (glob($tempDir . "images/gallery/*") as $file) {
        copy($file, $productImageFolder . basename($file));
    }
}

/* Move category images */
if (is_dir($tempDir . "images/categories/")) {

    foreach (glob($tempDir . "images/categories/*") as $file) {
        copy($file, $categoryImageFolder . basename($file));
    }
}

/* =====================================================
   CLEAN TEMP FOLDER
===================================================== */

function deleteFolder($folder) {

    foreach (glob($folder . "/*") as $file) {

        if (is_dir($file)) {
            deleteFolder($file);
        } else {
            unlink($file);
        }
    }

    rmdir($folder);
}

if (is_dir($tempDir)) {
    deleteFolder($tempDir);
}

/* ================= SUCCESS ================= */

echo "<h2 style='color:green;'>Import Completed Successfully ✅</h2>";
