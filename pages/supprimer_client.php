<?php
session_start();
include "db.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST["supprimer"]) && $_POST["supprimer"] != "") {
    $id = $_POST["supprimer"];

    $sql = "DELETE FROM client WHERE id_client = $id";
    mysqli_query($conn, $sql);

    header("Location: dashboard.php"); 
    exit();
}
?>
