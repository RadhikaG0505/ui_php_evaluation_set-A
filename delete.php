<?php

include "db.php";
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = $conn->prepare("delete from plants where id = ?");
    $sql->bind_param("i", $id);
    if ($sql->execute()) {
        header("Location: dashboard_1.php");
        exit();
    } 
}

?>