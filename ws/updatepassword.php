<?php
include "../include/config.php";

$ret_msg = array("message" => "", "info" => "", "query" => "");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = isset($_POST["username"]) ? $_POST["username"] : "";
    $oldpassword = isset($_POST["oldpassword"]) ? $_POST["oldpassword"] : "";
    $newpassword = password_hash($_POST["newpassword1"], PASSWORD_DEFAULT);

    $sql = "SELECT enpassword FROM user WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    $info = "Update Fail!";
    $ret_msg["message"] = "FAIL";

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $enoldpassword = $row["enpassword"];

        if (password_verify($oldpassword, $enoldpassword)) {
            $sqlUpdate = "UPDATE user SET enpassword=? WHERE username=?";
            $stmtUpdate = $conn->prepare($sqlUpdate);
            $stmtUpdate->bind_param('ss', $newpassword, $username);
            $stmtUpdate->execute();
            if ($stmtUpdate->affected_rows > 0) {
                $info = "Update Successfully";
                $ret_msg["message"] = "OK";
                $ret_msg["info"] = $info;
                $ret_msg["query"] = $sqlUpdate;
            } else {
                $info = "Update Fail!";
                $ret_msg["message"] = "FAIL";
                $ret_msg["info"] = $info;
            }
        } 
    }

    echo json_encode($ret_msg);
} else {
    echo "OK, Connected to Web Service Successful !";
}
$conn->close();
