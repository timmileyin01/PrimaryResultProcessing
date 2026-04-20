<?php

include(base_app . "database/db.php");
include(base_app . "helpers/validateResult.php");




$table = 'results';

$errors = array();
$id = '';
$admin_no = '';
$student_name = '';
$subject_id = '';
$ca_score = '';
$exam_score = '';
$total_score = '';
$average_score = '';
$remark = '';




if (isset($_POST['add-result'])) {

    if (!empty($_POST['subject_id']) && !empty($_POST['admin_no'])) {
        $subject = selectOne('subjects', ['id' => $_POST['subject_id']]);
    }


    if (!empty($_POST['admin_no'])) {
        $student = selectOne('students', ['admin_no' => $_POST['admin_no']]);
        $_POST['student_name'] = $student['fname'] . ' ' . $student['mname'] . ' ' . $student['sname'];
    }

    $admin_no = $_POST['admin_no'];


    $errors = validateResult($_POST);

    




    if (count($errors) === 0) {
        $ca_score = $_POST['ca_score'];
    $exam_score = $_POST['exam_score'];

    $_POST['total_score'] = $ca_score + $exam_score;

    $_POST['average_score'] = $_POST['total_score'] / 2;


    if ($_POST['total_score'] >= 70) {
        $_POST['remark'] = 'Excellent';
    } elseif ($_POST['total_score'] > 64 && $_POST['total_score'] < 70) {
        $_POST['remark'] = 'V.Good';
    } elseif ($_POST['total_score'] > 59 && $_POST['total_score'] < 65) {
        $_POST['remark'] = 'Good';
    } elseif ($_POST['total_score'] > 49 && $_POST['total_score'] < 60) {
        $_POST['remark'] = 'Average';
    } elseif ($_POST['total_score'] > 39 && $_POST['total_score'] < 50) {
        $_POST['remark'] = 'Fair';
    } else {
        $_POST['remark'] = 'Poor';
    }
        unset($_POST['add-result']);

      
        $result_id = create($table, $_POST);


        $aggregate_scores = "SELECT SUM(`total_score`) AS count FROM `results` WHERE `admin_no` = $admin_no ";
        $duration = $conn->query($aggregate_scores);
        $record = $duration->fetch_array();
        $average_score = $record['count'];


        $avr = $average_score / 1200;

        $avr1 = number_format(($avr * 100), 2);


        $percent_score = $avr1;





        $confirm_percentage = "SELECT * FROM `percentage` WHERE `admin_no` = $admin_no";
        $st = $conn->prepare($confirm_percentage);
        $st->execute();
        $rec = $st->get_result()->fetch_all(MYSQLI_ASSOC);

        if ($rec) {
            $percent_update = "UPDATE `percentage` SET `percentage`= $percent_score WHERE `admin_no` = $admin_no";
            $exec = $conn->query($percent_update);
        } else {
            $percent_update = "INSERT INTO `percentage`(`admin_no`, `percentage`) VALUES ($admin_no, $percent_score)";
            $exec = $conn->query($percent_update);
        }






        $_SESSION['message'] = 'Result Added Successfully';
        $_SESSION['type'] = 'success';
        header('location: ' . './add-result');
        exit();
    } else {
       
        
        $admin_no = $_POST['admin_no'];
        
        $subject_id = $_POST['subject_id'];      
        $ca_score = $_POST['ca_score'];
        $exam_score = $_POST['exam_score'];
        
        
    }
}







if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $_SESSION['re_id'] = $id;
    $result = selectOne($table, ['id' => $id]);

    $admin_no = $result['admin_no'];
   
    $subject_id = $result['subject_id'];
    
    $ca_score = $result['ca_score'];
    $exam_score = $result['exam_score'];

    
}





if (isset($_POST['update-btn'])) {
    if (!empty($_POST['subject_id']) && !empty($_POST['admin_no'])) {
        $subject = selectOne('subjects', ['id' => $_POST['subject_id']]);
    }


    if (!empty($_POST['admin_no'])) {
        $student = selectOne('students', ['admin_no' => $_POST['admin_no']]);
        $_POST['student_name'] = $student['fname'] . ' ' . $student['mname'] . ' ' . $student['sname'];
    }

    $admin_no = $_POST['admin_no'];


    $errors = validateResultUpdate($_POST);

    






    if (count($errors) === 0) {
        $ca_score = $_POST['ca_score'];
    $exam_score = $_POST['exam_score'];

    $_POST['total_score'] = $ca_score + $exam_score;

    $_POST['average_score'] = $_POST['total_score'] / 2;


    if ($_POST['total_score'] >= 70) {
        $_POST['remark'] = 'Excellent';
    } elseif ($_POST['total_score'] > 64 && $_POST['total_score'] < 70) {
        $_POST['remark'] = 'V.Good';
    } elseif ($_POST['total_score'] > 59 && $_POST['total_score'] < 65) {
        $_POST['remark'] = 'Good';
    } elseif ($_POST['total_score'] > 49 && $_POST['total_score'] < 60) {
        $_POST['remark'] = 'Average';
    } elseif ($_POST['total_score'] > 39 && $_POST['total_score'] < 50) {
        $_POST['remark'] = 'Fair';
    } else {
        $_POST['remark'] = 'Poor';
    }

        $id = $_SESSION['re_id'];
        unset($_POST['update-btn'], $_POST['id']);
        update($table, $id, $_POST);
        unset($_SESSION['re_id']);




        $aggregate_scores = "SELECT SUM(`total_score`) AS count FROM `results` WHERE `admin_no` = $admin_no ";
        $duration = $conn->query($aggregate_scores);
        $record = $duration->fetch_array();
        $average_score = $record['count'];


        $avr = $average_score / 1200;

        $avr1 = number_format(($avr * 100), 2);


        $percent_score = $avr1;


        

        $confirm_percentage = "SELECT * FROM `percentage` WHERE `admin_no` = $admin_no";
        $st = $conn->prepare($confirm_percentage);
        $st->execute();
        $rec = $st->get_result()->fetch_all(MYSQLI_ASSOC);

        if ($rec) {
            $percent_update = "UPDATE `percentage` SET `percentage`= $percent_score WHERE `admin_no` = $admin_no";
            $exec = $conn->query($percent_update);
        } else {
            $percent_update = "INSERT INTO `percentage`(`admin_no`, `percentage`) VALUES ($admin_no, $percent_score)";
            $exec = $conn->query($percent_update);
        }

        



        $_SESSION['message'] = 'Result Updated successfully';
        $_SESSION['type'] = 'success';
        header('location: ' . './results');
        exit();
    } else {
        $admin_no = $_POST['admin_no'];
        
        $subject_id = $_POST['subject_id'];      
        $ca_score = $_POST['ca_score'];
        $exam_score = $_POST['exam_score'];
    }
}



if (isset($_GET['del_id'])) {
    $id = $_GET['del_id'];

    $student_admin_no = selectOne('results', ['id' => $id]);

    $admin_no = $student_admin_no['admin_no'];
    
    $count = delete($table, $id);
    $aggregate_scores = "SELECT SUM(`total_score`) AS count FROM `results` WHERE `admin_no` = $admin_no ";
        $duration = $conn->query($aggregate_scores);
        $record = $duration->fetch_array();
        $average_score = $record['count'];


        $avr = $average_score / 1200;

        $avr1 = number_format(($avr * 100), 2);


        $percent_score = $avr1;

        $confirm_percentage = "SELECT * FROM `percentage` WHERE `admin_no` = $admin_no";
        $st = $conn->prepare($confirm_percentage);
        $st->execute();
        $rec = $st->get_result()->fetch_all(MYSQLI_ASSOC);

        if ($rec) {
            $percent_update = "UPDATE `percentage` SET `percentage`= $percent_score WHERE `admin_no` = $admin_no";
            $exec = $conn->query($percent_update);
        }


    if ($count) {


        $_SESSION['message'] = 'Result Deleted successfully';
        $_SESSION['type'] = 'success';


        header("location: " . './results');
        exit();
    } else {
        $_SESSION['message'] = 'Result not Deleted';
        $_SESSION['type'] = 'error';


        header("location: " . './results');
        exit();
    }
}


