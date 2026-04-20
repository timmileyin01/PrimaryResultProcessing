<?php

include(base_app . "database/db.php");


$errors = array();

$id_number = "";
$password = "";



function validateLogin($login)
{
    $errors = array();

    if (empty($login['id_number'])) {
        array_push($errors, 'ID Number is required');
    }

    if (empty($login['password'])) {
        array_push($errors, 'Password required');
    }
    return $errors;
}






if (isset($_POST['login'])) {
    $errors = validateLogin($_POST);

    
    $staff = selectOne('staff', ['staff_id' => $_POST['id_number']]);

    if (count($errors) === 0) {

       if ($staff) {
            if (password_verify($_POST['password'], $staff['password'])) {

                if ($staff['admin'] == "result_staff") {
                    $_SESSION['id'] = $staff['id'];
                    $_SESSION['id_number'] = $staff['staff_id'];
                    $_SESSION['admin'] = 'result_staff';
                    $_SESSION['message'] = 'Welcome, ' . $staff['name'];
                    $_SESSION['type'] = 'success';


                    header('location: ' . './admin/');

                    exit();
                } elseif ($staff['admin'] == "result_admin") {
                    $_SESSION['id'] = $staff['id'];
                    $_SESSION['id_number'] = $staff['staff_id'];
                    $_SESSION['admin'] = 'result_admin';
                    $_SESSION['message'] = 'Welcome, ' . $staff['name'];
                    $_SESSION['type'] = 'success';


                    header('location: ' . './admin/');

                    exit();
                }
            } else {
                array_push($errors, 'wrong credentials');
            }
        } else {
            array_push($errors, 'wrong credentials');
        }
    }

    $id_number = $_POST['id_number'];
    $password = $_POST['password'];
}
