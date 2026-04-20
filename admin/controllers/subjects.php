<?php

include(base_app . "database/db.php");
include(base_app . "helpers/validateSubject.php");



$table = 'subjects';

$errors = array();
$id = '';
$subject = '';



$subjects = selectAll($table);









if (isset($_POST['add-subject'])) {
    $errors = validateSubject($_POST);

    


    if (count($errors) === 0) {
        unset($_POST['add-subject']);
        $subject_id = create($table, $_POST);
        $_SESSION['message'] = 'Subject created successfully';
        $_SESSION['type'] = 'success';
        header('location: ' . './add-subject');
        exit();
    } else {
        $subject = $_POST['subject'];
        
    }
}



if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $subject_name = selectOne($table, ['id' => $id]);

    $id = $subject_name['id'];
    $subject = $subject_name['subject'];
    
}




if (isset($_POST['update-btn'])) {
    $errors = validateSubjectUpdate($_POST);

   

    if (count($errors) === 0) {
        $id = $_POST['id'];
        unset($_POST['update-btn'], $_POST['id']);
        
        

        update($table, $id, $_POST);
        

        $_SESSION['message'] = 'Subject Updated successfully';
        $_SESSION['type'] = 'success';
        header('location: ' . './subjects');
        exit();
    } else {
        $id = $_POST['id'];
        $subject = $_POST['subject'];
        
    }
}

if (isset($_GET['del_id'])) {
    $id = $_GET['del_id'];

    $results = "SELECT * FROM `results` WHERE `subject_id` = $id";
        $st = $conn->prepare($results);
        $st->execute();
        $rec = $st->get_result()->fetch_all(MYSQLI_ASSOC);

        if ($rec) {
            $admin_no_update = "UPDATE `results` SET `subject_id`= 1 WHERE `subject_id` = $id";
            $exec = $conn->query($admin_no_update);
        } 

    $count = delete($table, $id);

    if ($count) {


        $_SESSION['message'] = 'Subject Deleted successfully';
        $_SESSION['type'] = 'success';


        header("location: " . './subjects');
        exit();
    } else {
        $_SESSION['message'] = 'Subject not Deleted';
        $_SESSION['type'] = 'error';


        header("location: " . './subjects');
        exit();
    }
}
