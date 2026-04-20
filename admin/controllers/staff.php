<?php

include(base_app . "database/db.php");
include(base_app . "helpers/validateStaff.php");

$errors = array();

$name = "";
$email = "";
$admin = "";
$p_no = "";

$staff_id = "";
$password = "";
$passwordConf = "";

$table = 'staff';


if (isset($_GET['id'])) {
    $staff = selectOne($table, ['id' => $_GET['id']]);
    $id = $staff['id'];
    $_SESSION['sta_id'] = $id;
    $name = $staff['name'];
    $email = $staff['email'];
    $p_no = $staff['p_no'];
    $admin = $staff['admin'];
    $staff_id = $staff['staff_id'];
}


if (isset($_GET['del_id'])) {
    $id = $_GET['del_id'];


    $staff = selectOne($table, ['id' => $id]);

    $image = $staff['avatar'];
    $path = (base_app . 'uploads/') . $image;

    $count = delete($table, $id);

    if (file_exists($path)) {
        unlink($path);

        $_SESSION['message'] = 'Staff Deleted successfully';
        $_SESSION['type'] = 'success';


        header("location: " . './manage-staff.php');
        exit();
    } else {
        $_SESSION['message'] = 'Staff not Deleted';
        $_SESSION['type'] = 'error';


        header("location: " . './manage-staff.php');
        exit();
    }
}


/*
function loginUser($user)
{
    $_SESSION['id'] = $user['id'];
    $_SESSION['id_number'] = $user['id_number'];

    if ($user['admin'] == 'repo_super_admin') {
        $_SESSION['admin'] = 'repo_super_admin';
        $_SESSION['message'] = 'Welcome, ' . $user['firstname'];
        $_SESSION['type'] = 'success';


        header('location: ' . './admin/');

        exit();
    } elseif ($user['admin'] == 'repo_admin') {
        $_SESSION['admin'] = 'repo_admin';
        $_SESSION['message'] = 'Welcome, ' . $user['firstname'];
        $_SESSION['type'] = 'success';


        header('location: ' . './admin/');

        exit();
    } elseif ($user['admin'] == 'repo_user') {
        $_SESSION['admin'] = 'repo_user';
        $_SESSION['message'] = 'Welcome, ' . $user['firstname'];
        $_SESSION['type'] = 'success';


        header('location: ' . './student');

        exit();
    }
}


if (isset($_POST['login-btn'])) {
    $errors = validateLogin($_POST);

    if (count($errors) === 0) {
        $user = selectOne($table, ['id_number' => $_POST['id_number']]);


        if ($user && password_verify($_POST['password'], $user['password'])) {
            loginUser($user);
        } else {
            array_push($errors, 'wrong credentials');
        }
    }

    $id_number = $_POST['id_number'];
    $password = $_POST['password'];
}
*/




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





if (isset($_POST['add-staff'])) {
    $password1 = $_POST['password'];
    $password1_hash = $_POST['passwordConf'];
    $errors = validateStaff($_POST);

    $formIndex = 'avatar';


    $filetype = ['jpg', 'png', 'webp', 'jpeg'];


    $file_s = selectOne('settings', ['id' => 1]);
    $filesize = $file_s['max_upload'];










    if (count($errors) === 0) {


        unset($_POST['add-staff'], $_POST['passwordConf']);

        if (!empty($_FILES['avatar']['name'])) {
            $file_name = time() . '_' . $_FILES['avatar']['name'];
            $destination = base_app . "uploads/" . $file_name;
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

        if ($_POST['admin'] == 1) {
            $_POST['admin'] = 'result_staff';
        } elseif ($_POST['admin'] == 2) {
            $_POST['admin'] = 'result_admin';
        }

        $staff_id = create($table, $_POST);

        $_SESSION['message'] = 'Staff Created successfully';
        $_SESSION['type'] = 'success';


        header("location: " . './manage-staff.php');
        exit();
    } else {
        $name = $_POST['name'];
$email = $_POST['email'];

$p_no = $_POST['p_no'];



        if ($_POST['admin'] == 1) {
            $_POST['admin'] = 'result_staff';
        } elseif ($_POST['admin'] == 2) {
            $_POST['admin'] = 'result_admin';
        } 
        $admin = $_POST['admin'];
        

        $staff_id = $_POST['staff_id'];
        $password = $password1;
        $passwordConf = $password1_hash;
    }
}

if (isset($_POST['add-matric'])) {

     $matric = $_POST['id_number'];
     $user = selectOne($table, ['id_number' => $matric]);
     unset($_POST['add-matric']);
     
     if (!$matric) {
        array_push($errors, "You need to put a Matric ID");
    }elseif ($user){
         array_push($errors, "User Exists");

     }else {
         $user_id = create($table, $_POST);
    
         $_SESSION['message'] = 'Matric Added successfully';
         $_SESSION['type'] = 'success';
     }



        
}







if (isset($_POST['update-btn'])) {
    $password1 = $_POST['password'];
    $password1_hash = $_POST['passwordConf'];
    $id = $_SESSION['sta_id'];

    $errors = validateStaffUpdate($_POST);
    unset($_POST['update-btn'], $_POST['id'], $_POST['passwordConf']);


    $formIndex = 'avatar';


    $filetype = ['jpg', 'png', 'webp', 'jpeg'];


    $file_s = selectOne('settings', ['id' => 1]);
    $filesize = $file_s['max_upload'];





    if (count($errors) === 0) {


        unset($_POST['edit-user'], $_POST['passwordConf']);

        if (!empty($_FILES['avatar']['name'])) {
            $file_name = time() . '_' . $_FILES['avatar']['name'];
            $destination = base_app . "uploads/" . $file_name;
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

        if ($_POST['admin'] == 1) {
            $_POST['admin'] = 'result_staff';
        } elseif ($_POST['admin'] == 2) {
            $_POST['admin'] = 'result_admin';
        }

        $post = selectOne($table, ['id' => $id]);

        $file1 = $post['avatar'];
        $path1 = (base_app . 'uploads/') . $file1;


        if (file_exists($path1)) {
            unlink($path1);
        }
        $staff_id = update($table, $id, $_POST);

        unset($_SESSION['sta_id']);

        $_SESSION['message'] = 'Staff Updated successfully';
        $_SESSION['type'] = 'success';


        header("location: " . './manage-staff.php');
        exit();
    } else {
        $name = $_POST['name'];
        $email = $_POST['email'];
        
        $p_no = $_POST['p_no'];
        
        
        
                if ($_POST['admin'] == 1) {
                    $_POST['admin'] = 'result_staff';
                } elseif ($_POST['admin'] == 2) {
                    $_POST['admin'] = 'result_admin';
                } 
                $admin = $_POST['admin'];
                
        
                $staff_id = $_POST['staff_id'];
                $password = $password1;
                $passwordConf = $password1_hash;
    }
}
