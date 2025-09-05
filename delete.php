<?php
require_once 'conn.php';

if(isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $q = "DELETE FROM contacts WHERE id = '$id'";
    $result = $mysqli->query($q);
    echo $result ? "success" : "error";
}
?>