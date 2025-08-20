<?php

include "../include/config.php";

$responseWS = array("status" => "OK", "url" => "", "typeupload" => "");

$typeupload = "profile";
$filePath = $image_upload_path[$typeupload];

try {

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["id"])) {

        $id = $_POST["id"];
        $fileName = $_FILES['inputFile']['name'];

        $fileType = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp = $_FILES['inputFile']['tmp_name'];
        $newFileName = "profileId" . $_POST["id"] . "." . $fileType;
        $targetFile = $filePath . $newFileName;

        $responseWS["status"] = "FAIL";
        $responseWS["typeupload"] = $typeupload;

        $allowed = array("jpeg", "gif", "png", "jpg");

        if (!in_array($fileType, $allowed)) {

            $responseWS["url"] = "";
            $responseWS["detail"] = "Destination=$targetFile,fileType=$fileType อนุญาตให้ Upload เฉพาะไฟล์ภาพ jpg,jpeg,gif และ png เท่านั้น";
        } else {

            if (move_uploaded_file($fileTemp, $targetFile)) {
                $responseWS["status"] = "OK";
                $responseWS["newfilename"] = $newFileName;
                $responseWS["source"] = $fileTemp;
                $responseWS["destination"] = $targetFile;
                $responseWS["url"] = $baseHTTP . $baseURL . $image_url_path[$typeupload] . $newFileName;
                $responseWS["detail"] = "moving from " . $fileTemp . " to " . $targetFile;

                //=== ทำการ update ค่า url ลงในตาราง user ===//
                $sql = "UPDATE user SET picture_URL='" . $responseWS["url"] . "' WHERE id=$id";
                $result = $conn->query($sql);
                if ($conn->affected_rows > 0) {
                    $responseWS["detail"] = "Update Successfully";
                } else {
                    $responseWS["detail"] = "Cannot Update ".$sql;
                }
                $conn->close();
            } else {
                $responseWS["source"] = $fileTemp;
                $responseWS["destination"] = $targetFile;
                $responseWS["detail"] = "moving from " . $fileTemp . " to " . $targetFile;
                $responseWS["error"] = $_FILES['inputFile']['error'];
            }
        }
    } else {
        $responseWS["detail"] = "ไม่มีการ Upload ไฟล์";
    }
} catch (Exception $ex) {
    throw $ex;
}

echo json_encode($responseWS);
