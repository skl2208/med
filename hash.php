<?php
include "include/config.php";

$targetUsername = 'dev';

$sql = "SELECT username,password FROM user";
$stmtSelect = $conn->prepare($sql);
//$stmtSelect->bind_param("s", $targetUsername);
$stmtSelect->execute();
$result = $stmtSelect->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $plainPassword = $row["password"];
        $targetUsername = htmlspecialchars($row['username']);
        if (!empty($plainPassword)) {

            $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
            $sqlupdate = "UPDATE user SET enpassword=? WHERE username=?";
            $stmtupdate = $conn->prepare($sqlupdate);
            $stmtupdate->bind_param("ss", $hashedPassword, $targetUsername);

            if ($stmtupdate->execute()) {
                if ($stmtupdate->affected_rows > 0) {
                    echo "Success !";
                } else {
                    echo "Not update !";
                }
            }
        }
    }
}

?>