<?php

include(base_app . "database/db.php");
include(base_app . "helpers/validateStudent.php");

$errors = array();

$sname = "";
$fname = "";
$email = "";
$mname = "";

$gender = "";

$admin_no = "";


$table = 'students';



if (isset($_GET['id'])) {
    $user = selectOne($table, ['id' => $_GET['id']]);
    $id = $user['id'];
    $_SESSION['use_id'] = $id;
    $sname = $user['sname'];
    $fname = $user['fname'];

    $admin_no =$user['admin_no'];
    $_SESSION['admin_no'] = $admin_no;
   
    $mname = $user['mname'];
    $gender = $user['gender'];
    
}


if (isset($_GET['del_id'])) {
    $id = $_GET['del_id'];
    $user = selectOne($table, ['id' => $id]);

    $admin_no = $user['admin_no'];

    $results = "SELECT * FROM `results` WHERE `admin_no` = $admin_no";
        $st = $conn->prepare($results);
        $st->execute();
        $rec = $st->get_result()->fetch_all(MYSQLI_ASSOC);
        
        if ($rec) {
            $admin_no_update = "DELETE FROM students WHERE `students`.`admin_no` = $admin_no";
            $exec = $conn->query($admin_no_update);
        } 

        $percentage = "SELECT * FROM `percentage` WHERE `admin_no` = $admin_no";
        $st1 = $conn->prepare($percentage);
        $st1->execute();
        $rec1 = $st1->get_result()->fetch_all(MYSQLI_ASSOC);
        
        if ($rec1) {
            $admin_no_update = "DELETE FROM percentage WHERE `percentage`.`admin_no` = $admin_no";
            $exec = $conn->query($admin_no_update);
        } 


    

    $count = delete($table, $id);

    

        $_SESSION['message'] = 'Student Deleted successfully';
        $_SESSION['type'] = 'success';


        header("location: " . './students');
        exit();
   
}









/*
if (isset($_POST['register-btn'])) {

    $errors = validateUser($_POST);

    $formIndex = 'image';


    $filetype = ['jpg', 'png', 'webp', 'jpeg'];


    $filesize = 1000000;










    if (count($errors) === 0) {

        $password1 = $_POST['password'];
        $passwordConf1 = $_POST['passwordConf'];

        unset($_POST['register-btn'], $_POST['passwordConf']);
        if (!empty($_FILES['image']['name'])) {
            $file_name = time() . '_' . $_FILES['image']['name'];
            $destination = base_app . "uploads/" . $file_name;
            $errors = validateFile($_FILES, $formIndex, $filetype, $filesize);
            if (count($errors) == 0) {
                $result = move_uploaded_file($_FILES['image']['tmp_name'], $destination);

                if ($result) {
                    $_POST['image'] = $file_name;
                } else {
                    array_push($errors, "Failed to Upload Image");
                }
            }
        } else {
            array_push($errors, "Image Required");
        }

        $_POST['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);


        $user_id = create($table, $_POST);
        $user = selectOne($table, ['id' => $user_id]);

        //login user in
        loginUser($user);
    } else {
        $name = $_POST['name'];
        $nick = $_POST['username'];
        $email_or_no = $_POST['email'];
        $p_no = $_POST['p_no'];
        $password = $password1;
        $passwordConf = $passwordConf1;
    }
}

*/




/*

if (isset($_POST['register'])) {
    $matric = $_POST['id_number'];
    $verify =  selectOne('users', ['id_number' => $matric]);
    $password1 = $_POST['password'];
    $password1_hash = $_POST['passwordConf'];
    if ($verify && empty($verify['email'])) {


        

        $errors = validateRegister($_POST);
        unset($_POST['register'], $_POST['passwordConf']);


        $formIndex = 'avatar';


        $filetype = ['jpg', 'png', 'webp', 'jpeg'];


        $file_s = selectOne('settings', ['id' => 1]);
        $filesize = $file_s['max_upload'];





        if (count($errors) === 0) {


            

            if (!empty($_FILES['avatar']['name'])) {
                $file_name = time() . '_' . $_FILES['avatar']['name'];
                $destination = "./student/uploads/" . $file_name;
                $errors = validateFile($_FILES, $formIndex, $filetype, $filesize);
                if (count($errors) == 0) {
                    $result = move_uploaded_file($_FILES['avatar']['tmp_name'], $destination);

                    if ($result) {
                        $_POST['avatar'] = $file_name;
                    } else {
                        array_push($errors, "Failed to Upload Image");
                    }
                }
            } else {
                array_push($errors, "Image Required");
            }

            $password_hash = $_POST['password'];
            $_POST['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $id = $verify['id'];
            
            $post = selectOne($table, ['id' => $id]);

            $file1 = $post['avatar'];
            $path1 = ('./student/uploads/') . $file1;


            if (file_exists($path1)) {
                unlink($path1);
            }
            
            
            $user_id = update($table, $id, $_POST);

        

            $login = selectOne($table, ['id' => $id]);
            loginUser($login);
        } else {
            $surname = $_POST['surname'];
            $firstname = $_POST['firstname'];
            $email = $_POST['email'];
            $othernames = $_POST['othernames'];
            $admin = $_POST['admin'];
            $gender = $_POST['gender'];

            $id_number = $_POST['id_number'];
            $password = $password1;
            $passwordConf = $password1_hash;
        }
    } elseif ($verify && !empty($verify['email'])) {
        array_push($errors, "You have already Registered");
        $surname = $_POST['surname'];
        $firstname = $_POST['firstname'];
        $email = $_POST['email'];
        $othernames = $_POST['othernames'];
        $admin = $_POST['admin'];
        $gender = $_POST['gender'];

        $id_number = $_POST['id_number'];
        $password = $password1;
        $passwordConf = $password1_hash;
    } else {
        array_push($errors, "You are not allowed to Register");
        $surname = $_POST['surname'];
        $firstname = $_POST['firstname'];
        $email = $_POST['email'];
        $othernames = $_POST['othernames'];
        $admin = $_POST['admin'];
        $gender = $_POST['gender'];

        $id_number = $_POST['id_number'];
        $password = $password1;
        $passwordConf = $password1_hash;
    }
}


*/



if (isset($_POST['add-student'])) {
   
    $errors = validateStudent($_POST);

   


    

    if (count($errors) === 0) {


        unset($_POST['add-student']);

       


        $user_id = create($table, $_POST);

        $_SESSION['message'] = 'Student Created successfully';
        $_SESSION['type'] = 'success';


        header("location: " . './add-student');
        exit();
    } else {
        $sname = $_POST['sname'];
        $fname = $_POST['fname'];
        
        $mname = $_POST['mname'];
        $gender = $_POST['gender'];
        

        $admin_no = $_POST['admin_no'];
        
    }
}









if (isset($_POST['update-btn'])) {
   
    $id = $_SESSION['use_id'];

    $errors = validateStudentUpdate($_POST);
    unset($_POST['update-btn'], $_POST['id']);


   




    if (count($errors) === 0) {


       

       
        $admin_no = $_SESSION['admin_no'];
        $new_admin_no = $_POST['admin_no'];
        
        unset($_SESSION['use_id'], $_SESSION['admin_no']);
        
        update($table, $id, $_POST);
     
        $results = "SELECT * FROM `results` WHERE `admin_no` = $admin_no";
        $st = $conn->prepare($results);
        $st->execute();
        $rec = $st->get_result()->fetch_all(MYSQLI_ASSOC);

        if ($rec) {
            $admin_no_update = "UPDATE `results` SET `admin_no`= $new_admin_no WHERE `admin_no` = $admin_no";
            $exec = $conn->query($admin_no_update);
        } 

        $percentage = "SELECT * FROM `percentage` WHERE `admin_no` = $admin_no";
        $st1 = $conn->prepare($percentage);
        $st1->execute();
        $rec1 = $st1->get_result()->fetch_all(MYSQLI_ASSOC);

        if ($rec1) {
            $admin_no_update = "UPDATE `percentage` SET `admin_no`= $new_admin_no WHERE `admin_no` = $admin_no";
            $exec = $conn->query($admin_no_update);
        } 


        

        $_SESSION['message'] = 'Student Updated successfully';
        $_SESSION['type'] = 'success';


        header("location: " . './students');
        exit();
    } else {
        $sname = $_POST['sname'];
        $fname = $_POST['fname'];
        
        $mname = $_POST['mname'];
       
        $gender = $_POST['gender'];
        
        $admin_no = $_POST['admin_no'];
        
    }
}
