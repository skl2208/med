<?php
//========== Web Service สำหรับบันทึกข้อมูลลงใน DB ============ //
//========= เกิดขึ้นทุกครั้งทีมีการ upload ภาพขึ้นไป =============== //
//========== จะต้องทำการบันทึกเพื่อเก็บลงในคลังภาพ ============== //

include "../inc/config.php";

$ret_msg = array("message" => "");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $json_data = file_get_contents("php://input");
    $post_vars = json_decode($json_data, true);


    // New pic catagory insert
    $catagory = $post_vars["catagory"];
    if (isset($_POST["catagory"])) {
        $catagory = $_POST["catagory"];
    }
    $catagory_desc = $post_vars["catagory_desc"];
    if (isset($_POST["catagory_desc"])) {
        $catagory_desc = $_POST["catagory_desc"];
    }
    $status = $post_vars["status"];
    if (isset($_POST["status"])) {
        $status = $_POST["status"];
    }
    $isnews = $post_vars["isnews"];
    if (isset($_POST["isnews"])) {
        $isnews = $_POST["isnews"];
    } else {
        $isnews = "N";
    }
    $priority = $post_vars["priority"];
    if (isset($_POST["priority"])) {
        $priority = $_POST["priority"];
    } else {
        $priority = 0;
    }
    $id = $post_vars["id"];
    if (isset($_POST["id"])) {
        $id = $_POST["id"];
    }

    if ($id == 0 || $id == null || $id == "") {
        //=========== INSERT ==========
        try {
            $sql = "INSERT INTO pic_catagory (catagory,catagory_desc,status,isnews,priority) VALUES (?,?,?,?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('sssss', $catagory, $catagory_desc, $status,$isnews,$priority);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $ret_msg["message"] = "OK";
                $ret_msg["info"] = "Parameters sql=$sql | catagory=$catagory,catagory_desc=$catagory_desc,status=$status";
            } else {
                $ret_msg["message"] = "FAIL Insert";
                $ret_msg["info"] = "Parameters sql=$sql | catagory=$catagory,catagory_desc=$catagory_desc,status=$status";
            }
        } catch (Exception $e) {
            $ret_msg["message"] = "FAIL Insert";
            $ret_msg["info"] = "Exception:$e";
        }
    } else {
        //=========== UPDATE ==========
        try {
            $sql = "UPDATE pic_catagory SET catagory=?,catagory_desc=?,status=?,isnews=?,priority=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('sssssi', $catagory, $catagory_desc, $status,$isnews,$priority, $id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $ret_msg["message"] = "OK";
                $ret_msg["info"] = "Parameters sql=$sql | catagory=$catagory,catagory_desc=$catagory_desc,status=$status";
            } else {
                $ret_msg["message"] = "FAIL Update";
                $ret_msg["info"] = "Parameters sql=$sql | catagory=$catagory,catagory_desc=$catagory_desc,status=$status";
            }
        } catch (Exception $e) {
            $ret_msg["message"] = "FAIL Update";
            $ret_msg["info"] = "Exception:$e";
        }
    }
    echo json_encode($ret_msg);
} else {
    echo "OK, Connected to Web Service Successful !";
}
$conn->close();
