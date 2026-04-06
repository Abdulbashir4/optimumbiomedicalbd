<?php
include "../../server_connection.php";

/* ========= SECURITY ========= */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

if (
    empty($_POST['products']) &&
    empty($_POST['categories']) &&
    empty($_POST['subcategories']) &&
    empty($_POST['brands'])
) {
    exit("Nothing selected");
}

set_time_limit(0);
ini_set('memory_limit','512M');

$zip = new ZipArchive();
$zipName = "export_" . date("Ymd_His") . ".zip";

if ($zip->open($zipName, ZipArchive::CREATE) !== TRUE) {
    exit("Cannot create ZIP");
}

$data = [];

/* ================= HELPER FUNCTION ================= */
function fetchData($conn, $table, $ids, $column){

    if(empty($ids)) return [];

    $ids = implode(",", array_map('intval', $ids));

    $res = $conn->query("SELECT * FROM $table WHERE $column IN ($ids)");

    if(!$res){
        exit("Query Error: " . $conn->error);
    }

    return $res->fetch_all(MYSQLI_ASSOC);
}

/* ===================================================
   PRODUCTS (Main + Gallery + Auto Dependency)
=================================================== */

if (!empty($_POST['products'])) {

    $products = fetchData($conn, "products", $_POST['products'], "product_id");
    $data['products'] = $products;

    $subcategoryIds = [];
    $brandIds = [];

    /* ===== LOOP PRODUCTS ===== */
    foreach($products as $p){

        $subcategoryIds[] = $p['subcategory_id'];
        $brandIds[] = $p['brand_id'];

        /* ===== MAIN PRODUCT IMAGE (thumbnail) ===== */
        if (!empty($p['thumbnail'])) {

            $mainImgPath = "../../uploads/products/" . basename($p['thumbnail']);

            if (file_exists($mainImgPath)) {
                $zip->addFile(
                    $mainImgPath,
                    "images/products/" . basename($p['thumbnail'])
                );
            }
        }

        /* ===== GALLERY IMAGES ===== */
        if (!empty($p['gallery_images'])) {

            $galleryImages = json_decode($p['gallery_images'], true);

            if (is_array($galleryImages)) {

                foreach ($galleryImages as $gImg) {

                    $galleryPath = "../../uploads/products/" . basename($gImg);

                    if (file_exists($galleryPath)) {
                        $zip->addFile(
                            $galleryPath,
                            "images/gallery/" . basename($gImg)
                        );
                    }
                }
            }
        }
    }
    /* ===== END PRODUCT LOOP ===== */


    /* ===== AUTO INCLUDE SUBCATEGORIES ===== */
    if (!empty($subcategoryIds)) {

        $subcategories = fetchData(
            $conn,
            "subcategories",
            array_unique($subcategoryIds),
            "subcategory_id"
        );

        $data['subcategories'] = $subcategories;

        $categoryIds = [];

        foreach ($subcategories as $s) {
            $categoryIds[] = $s['category_id'];
        }

        /* ===== AUTO INCLUDE CATEGORIES ===== */
        if (!empty($categoryIds)) {

            $categories = fetchData(
                $conn,
                "categories",
                array_unique($categoryIds),
                "category_id"
            );

            $data['categories'] = $categories;

            foreach ($categories as $c) {

                if (!empty($c['category_image'])) {

                    $catImgPath = "../../uploads/categories/" . basename($c['category_image']);

                    if (file_exists($catImgPath)) {
                        $zip->addFile(
                            $catImgPath,
                            "images/categories/" . basename($c['category_image'])
                        );
                    }
                }
            }
        }
    }

    /* ===== AUTO INCLUDE BRANDS ===== */
    if (!empty($brandIds)) {

        $brands = fetchData(
            $conn,
            "brands",
            array_unique($brandIds),
            "brand_id"
        );

        $data['brands'] = $brands;
    }
}

/* ===================================================
   MANUAL SELECT SUPPORT
=================================================== */

if (!empty($_POST['categories'])) {

    $categories = fetchData($conn,"categories",$_POST['categories'],"category_id");
    $data['categories'] = $categories;

    foreach($categories as $c){

        if (!empty($c['category_image'])) {

            $dbPath = $c['category_image'];

            if (file_exists("../../" . $dbPath)) {

                $zip->addFile(
                    "../../" . $dbPath,
                    "images/categories/" . basename($dbPath)
                );

            } else {

                $catImgPath = "../../uploads/categories/" . basename($dbPath);

                if (file_exists($catImgPath)) {

                    $zip->addFile(
                        $catImgPath,
                        "images/categories/" . basename($dbPath)
                    );
                }
            }
        }
    }
}


if (!empty($_POST['subcategories'])) {
    $data['subcategories'] = fetchData($conn,"subcategories",$_POST['subcategories'],"subcategory_id");
}

if (!empty($_POST['brands'])) {
    $data['brands'] = fetchData($conn,"brands",$_POST['brands'],"brand_id");
}

/* ================= SAVE JSON ================= */

file_put_contents("export_data.json", json_encode($data));
$zip->addFile("export_data.json","data.json");

$zip->close();

/* ================= FORCE CLEAN DOWNLOAD ================= */

if (ob_get_length()) {
    ob_clean();
}

header("Content-Type: application/zip");
header("Content-Disposition: attachment; filename=".$zipName);
header("Content-Length: " . filesize($zipName));
header("Pragma: no-cache");
header("Expires: 0");

readfile($zipName);

unlink("export_data.json");
unlink($zipName);

exit;
