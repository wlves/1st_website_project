<?php

require_once "include/connect.php";
$conn = db_connect();

if (isset($_GET["id"])) {
    $myeditid = $_GET["id"];

    $Query = "DELETE FROM who_can_cast WHERE who_can_cast_id = '".$myeditid."'";

    $insertAdd = mysqli_query($conn, $Query);
    if ($insertAdd) {
        $txt = '<div align="center">++ Loading data ++</div>';
        $url = "who_can_cast.php";
        printf("<html><meta http-equiv='Refresh' content='0;url=".$url."' /><body>".$txt."</body></html>");
    } else {
        $mage = "Error, please contact admin";
        echo $mage;
    }
} else {
    printf("<html><meta http-equiv='Refresh' content='0;url=who_can_cast.php' /><body>loading</body></html>");
}
?>