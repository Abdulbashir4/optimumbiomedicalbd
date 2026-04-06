<?php
include "../server_connection.php";

/* ==========================
   Receive & Sanitize Input
========================== */
$name    = trim($_POST['company_name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$facebook = trim($_POST['facebook'] ?? '');
$youtube = trim($_POST['youtube'] ?? '');
$email   = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$about = trim($_POST['about_us'] ?? '');
$map_location = trim($_POST['map_location'] ?? '');

$uploadDir = "../uploads/side_image/";
$allowedTypes = ['image/jpeg','image/png','image/webp'];
$maxSize = 2 * 1024 * 1024;

/* ==========================
   Get Old Images
========================== */
$oldData = $conn->query("SELECT logo,banner FROM company_info WHERE id=1");
$old = $oldData->fetch_assoc();

/* ==========================
   Single Image Upload
========================== */
function uploadImage($file,$oldFile,$conn,$column,$uploadDir,$allowedTypes,$maxSize){

    if(empty($file['name'])) return;

    if(!in_array($file['type'],$allowedTypes)) return;
    if($file['size'] > $maxSize) return;

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = uniqid("img_",true).".".$ext;

    if(move_uploaded_file($file['tmp_name'],$uploadDir.$newName)){

        if(!empty($oldFile)){
            $oldPath = $uploadDir.$oldFile;
            if(file_exists($oldPath)) unlink($oldPath);
        }

        $stmt = $conn->prepare("UPDATE company_info SET $column=? WHERE id=1");
        $stmt->bind_param("s",$newName);
        $stmt->execute();
    }
}

/* ==========================
   Multiple Image Upload
========================== */
function uploadMultiple($files,$column,$conn,$uploadDir,$allowedTypes,$maxSize){

    if(empty($files['name'][0])) return;

    $names = [];

    foreach($files['tmp_name'] as $key=>$tmp){

        if(!in_array($files['type'][$key],$allowedTypes)) continue;
        if($files['size'][$key] > $maxSize) continue;

        $ext = pathinfo($files['name'][$key],PATHINFO_EXTENSION);
        $newName = uniqid("img_",true).".".$ext;

        move_uploaded_file($tmp,$uploadDir.$newName);
        $names[] = $newName;
    }

    $json = json_encode($names);

    $stmt = $conn->prepare("UPDATE company_info SET $column=? WHERE id=1");
    $stmt->bind_param("s",$json);
    $stmt->execute();
}





/* ==========================
   Gallery Upload
========================== */

if(!empty($_FILES['gallery']['name'][0])){

    $galleryDir = "../uploads/gallery/";

    if(!is_dir($galleryDir)){
        mkdir($galleryDir,0777,true);
    }

    foreach($_FILES['gallery']['tmp_name'] as $key=>$tmp){

        if(!in_array($_FILES['gallery']['type'][$key],$allowedTypes)) continue;
        if($_FILES['gallery']['size'][$key] > $maxSize) continue;

        $ext = pathinfo($_FILES['gallery']['name'][$key], PATHINFO_EXTENSION);
        $newName = uniqid("gallery_",true).".".$ext;

        if(move_uploaded_file($tmp,$galleryDir.$newName)){

            $stmt = $conn->prepare("INSERT INTO company_gallery (image_name) VALUES (?)");
            $stmt->bind_param("s",$newName);
            $stmt->execute();
        }
    }
}

/* ==========================
   Execute Uploads
========================== */
uploadImage($_FILES['logo'],$old['logo'],$conn,"logo",$uploadDir,$allowedTypes,$maxSize);
uploadImage($_FILES['banner'],$old['banner'],$conn,"banner",$uploadDir,$allowedTypes,$maxSize);

uploadMultiple($_FILES['slider_image'],
               "slider_image",
               $conn,
               $uploadDir,
               $allowedTypes,
               $maxSize);

uploadMultiple($_FILES['right_slider'],
               "right_slider",
               $conn,
               $uploadDir,
               $allowedTypes,
               $maxSize);

/* ==========================
   Update Text Fields
========================== */
$stmt = $conn->prepare("
UPDATE company_info SET
company_name=?,
phone=?,
facebook=?,
youtube=?,
email=?,
address=?,
about_us=?,
map_location=?
WHERE id=1
");
$stmt->bind_param("ssssssss",$name,$phone,$facebook,$youtube,$email,$address,$about,$map_location);
$stmt->execute();

/* ==========================
   Redirect (ALWAYS LAST)
========================== */
header("Location: company_settings.php?success=1");
exit;
