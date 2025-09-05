<?php

    require_once 'conn.php';

    // Function to update avatar if file is uploaded
    function update_avatar($id, $mysqli) {
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $targetDir = "uploads/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $filename = uniqid() . '_' . basename($_FILES["photo"]["name"]);
            $targetFile = $targetDir . $filename;
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
                // Update photo path in database
                $q = "UPDATE contacts SET photo = '$targetFile' WHERE id = '$id'";
                $mysqli->query($q);
            }
        }
    }

    //if url parameter id exists
    if(isset($_REQUEST['id'])){
        //assign url parameters to variables
        $id = $_REQUEST['id'];
        $firstname = $_REQUEST['firstname'];
        $lastname = $_REQUEST['lastname'];
        $email = $_REQUEST['email'];
        $phone = $_REQUEST['phone'];
        //design query
        $q =   "UPDATE 
                    contacts 
                SET 
                    firstname = '$firstname', 
                    lastname = '$lastname', 
                    email = '$email', 
                    phone = '$phone'
                WHERE 
                    id = '$id' ";
        //execute query
        $result = $mysqli->query($q);
        // Call avatar update function
        update_avatar($id, $mysqli);
        $data['error'] = '0';
        if(!$result){
            $data['error'] = $mysqli->error();
        }
        //print array contents as json string
        print json_encode($data);
        //print_r($data);

        //file url: http://localhost\PD46B\ajax\katalogos\update.php?id=1&firstname=bla&lastname=bla&email=bla&phone=bla
    }

?>