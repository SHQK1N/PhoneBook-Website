<?php

    require_once 'conn.php';

    //if url parameter id exists
    if(isset($_REQUEST['id'])){
        //assign url parameter id value to variable
        $id = $_REQUEST['id'];
        //design query
        $q = "SELECT * FROM contacts WHERE id = $id";
        //execute query
        $result = $mysqli->query($q);
        //insert db records into data array
        $data   = $result->fetch_all(MYSQLI_ASSOC);
        //print array contents as json string
        print json_encode($data);
        //print_r($data);

        //file url: http://localhost\PD46B\ajax\katalogos\edit.php?id=1
    }

?>