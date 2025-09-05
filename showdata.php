<?php
    //include connection file
    require_once 'conn.php';
    header('Content-Type: application/json');
    //design db query
    $q = "SELECT * FROM contacts";
    //execute query
    $result = $conn->query($q);
    //insert db records into data array
    $data   = [];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    //print array contents as json string
    echo json_encode($data);

    //file url: http://localhost\PD46B\ajax\katalogos\showdata.php
?>