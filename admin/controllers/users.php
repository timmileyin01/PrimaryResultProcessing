<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

include(base_app . "database/db.php");
include(base_app . "helpers/validateUser.php");

$errors = array();

$surname = "";
$firstname = "";
$email = "";
$othernames = "";
$admin = "";
$gender = "";
$denomination = "";
$phone_number = "";
$password = "";
$passwordConf = "";
$username = "";
$verified = "";

$table = 'users';


if (isset($_GET['id'])) {
    $unique_id = test_input(spaceRemove($_GET['id']));
    $unique_id = htmlentities($unique_id);
    $user = selectOne($table, ['unique_id' => $unique_id]);

    if ($user) {
        $id = $user['unique_id'];
        $surname = $user['surname'];
        $firstname = $user['firstname'];
        $email = $user['email'];
        $othernames = $user['othernames'];
        $admin = $user['admin'];
        $gender = $user['gender'];

        $denomination = $user['denomination'];
        $phone_number = $user['phone_number'];
        $_SESSION['avatar'] = $user['avatar'];
        $verified = $user['verified'];
    } else {
        array_push($errors, "User Not found");
    }
}




function loginUser($user)
{
    $_SESSION['id'] = $user['id'];
    $_SESSION['unique_id'] = $user['unique_id'];

    if ($user['admin'] == 'church_super_admin') {
        $_SESSION['admin'] = 'church_super_admin';
        $_SESSION['message'] = 'Welcome, ' . $user['firstname'];
        $_SESSION['type'] = 'success';


        header('location: ' . './admin/');

        exit();
    } elseif ($user['admin'] == 'church_teacher') {
        $_SESSION['admin'] = 'church_teacher';
        $_SESSION['message'] = 'Welcome, ' . $user['firstname'];
        $_SESSION['type'] = 'success';


        header('location: ' . './admin/');

        exit();
    } elseif ($user['admin'] == 'church_member') {
        $_SESSION['admin'] = 'church_member';
        $_SESSION['message'] = 'Welcome, ' . $user['firstname'];
        $_SESSION['type'] = 'success';


        header('location: ' . './index');

        exit();
    }
}

function loginUserReg($user)
{





    $email = $user['email'];
    //Import PHPMailer classes into the global namespace
    //These must be at the top of your script, not inside a function



    require(base_app . 'PHPMailer/src/Exception.php');
    require(base_app . 'PHPMailer/src/PHPMailer.php');
    require(base_app . 'PHPMailer/src/SMTP.php');

    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    try {
        //Server settings
        //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'oluwaseyitimm02@gmail.com';                     //SMTP username
        $mail->Password   = 'jizdzdhkwmvfyvya';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('oluwaseyitimm02@gmail.com', 'Ekklesia');
        $mail->addAddress($email, $user['firstname']);     //Add a recipient




        //Content
        $mail->isHTML(true);                                  //Set email format to HTML

        $verification_code = rand(100000, 999999);;
        $mail->Subject = 'Email Verification';
        $mail->Body    = '<p>Your verification code is : <b style="font-size:30px;">' . $verification_code . '</b></p>';




        $mail->send();
        $content = array('verification_code' => $verification_code);

        $id = $user['id'];


        $user_id = update('users', $id, $content);

        //echo 'Message has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

    $_SESSION['message'] = $user['firstname'] . ', Verification code has been sent to your mail box';
    $_SESSION['type'] = 'success';
    $_SESSION['email_verify'] = $email;

    header('location: ' . './email_verification');

    exit();
}

if (isset($_POST['login-btn'])) {
    if (isset($_POST['csrf_token']) && validateToken($_POST['csrf_token'])) {

        $_POST['username'] = test_input(spaceRemove($_POST['username']));
        $_POST['password'] = test_input(spaceRemove($_POST['password']));
        $errors = validateLogin($_POST);

        if (count($errors) === 0) {
            $user = selectOne($table, ['email' => $_POST['username'], 'verified' => '1']);
            $user1 = selectOne($table, ['phone_number' => $_POST['username'], 'verified' => '1']);


            if ($user && password_verify($_POST['password'], $user['password'])) {
                loginUser($user);
            } elseif ($user1 && password_verify($_POST['password'], $user1['password'])) {
                loginUser($user1);
            } else {
                array_push($errors, 'wrong credentials or Your Account has not been verified');
            }
        }

        $username = $_POST['username'];
        $password = $_POST['password'];
    } else {
        array_push($errors, 'Something went wrong, Reload Form');
        $username = $_POST['username'];
        $password = $_POST['password'];
    }
}








if (isset($_POST['register'])) {
    if (isset($_POST['csrf_token']) && validateToken($_POST['csrf_token'])) {

        $_POST['verified'] = test_input(spaceRemove($_POST['verified']));
        $_POST['surname'] = test_input(spaceRemove($_POST['surname']));
        $_POST['firstname'] = test_input(spaceRemove($_POST['firstname']));
        $_POST['othernames'] = test_input(spaceRemove($_POST['othernames']));
        $_POST['email'] = test_input(spaceRemove($_POST['email']));
        $_POST['gender'] = test_input(spaceRemove($_POST['gender']));
        $_POST['admin'] = test_input(spaceRemove($_POST['admin']));
        $_POST['denomination'] = test_input(spaceRemove($_POST['denomination']));
        $_POST['phone_number'] = test_input(spaceRemove($_POST['phone_number']));
        $_POST['password'] = test_input($_POST['password']);
        $_POST['passwordConf'] = test_input($_POST['passwordConf']);

        $errors = validateRegister($_POST);

        if (count($errors) === 0) {
            $user_number = $_POST['phone_number'];
            $verify =  selectOne('users', ['phone_number' => $user_number]);


            $_POST['admin'] = urlSaveDecode($_POST['admin']);


            //if the validation of the inputs is error free
            if ($verify && empty($verify['email'])) {
                //if the user has his or her number on the database but have not registered
                $formIndex = 'avatar';


                $filetype = ['jpg', 'png', 'webp', 'jpeg'];


                $file_s = selectOne('settings', ['id' => 1]);
                $filesize = $file_s['max_upload'];
                


                if (!empty($_FILES['avatar']['name'])) {
                    $file_name = time() . '_' . $_FILES['avatar']['name'];
                    $destination = "./admin/uploads/" . $file_name;
                    $errors = validateFile($_FILES, $formIndex, $filetype, $filesize);
                    if (count($errors) == 0) {



                        $id = $verify['id'];





                        $_POST['avatar'] = $file_name;

                        $_POST['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);


                        /*
                        $_POST['unique_id'] = bin2hex(random_bytes(16));

                        $unique =  $_POST['unique_id'];

                        $unique_id = selectOne('users', ['unique_id' => $unique]);

                        while ($unique_id) {
                            $_POST['unique_id'] = bin2hex(random_bytes(16));
                        }*/


                        unset($_POST['register'], $_POST['passwordConf'], $_POST['csrf_token']);


                        $user_id = update($table, $id, $_POST);

                        $result = move_uploaded_file($_FILES['avatar']['tmp_name'], $destination);
                        if ($result) {






                            $login = selectOne($table, ['id' => $id]);
                            addUserMail($login);
                            loginUserReg($login);
                        } else {
                            array_push($errors, "Failed to Upload Image");
                            $surname = $_POST['surname'];
                            $firstname = $_POST['firstname'];
                            $email = $_POST['email'];
                            $othernames = $_POST['othernames'];
                            $gender = $_POST['gender'];
                            $denomination = $_POST['denomination'];
                            $phone_number = $_POST['phone_number'];
                            $password = $_POST['password'];
                            $passwordConf = $_POST['passwordConf'];
                        }
                    }
                } else {
                    array_push($errors, "Image Required");
                    $surname = $_POST['surname'];
                    $firstname = $_POST['firstname'];
                    $email = $_POST['email'];
                    $othernames = $_POST['othernames'];
                    $gender = $_POST['gender'];
                    $denomination = $_POST['denomination'];
                    $phone_number = $_POST['phone_number'];
                    $password = $_POST['password'];
                    $passwordConf = $_POST['passwordConf'];
                }
            } elseif ($verify && !empty($verify['email'])) {
                array_push($errors, "You have already Registered");
                $surname = $_POST['surname'];
                $firstname = $_POST['firstname'];
                $email = $_POST['email'];
                $othernames = $_POST['othernames'];
                $gender = $_POST['gender'];
                $denomination = $_POST['denomination'];
                $phone_number = $_POST['phone_number'];
                $password = $_POST['password'];
                $passwordConf = $_POST['passwordConf'];
            } else {
                array_push($errors, "You are not allowed to Register");
                $surname = $_POST['surname'];
                $firstname = $_POST['firstname'];
                $email = $_POST['email'];
                $othernames = $_POST['othernames'];
                $gender = $_POST['gender'];
                $denomination = $_POST['denomination'];
                $phone_number = $_POST['phone_number'];
                $password = $_POST['password'];
                $passwordConf = $_POST['passwordConf'];
            }
        } else {
            $surname = $_POST['surname'];
            $firstname = $_POST['firstname'];
            $email = $_POST['email'];
            $othernames = $_POST['othernames'];
            $gender = $_POST['gender'];
            $denomination = $_POST['denomination'];
            $phone_number = $_POST['phone_number'];
            $password = $_POST['password'];
            $passwordConf = $_POST['passwordConf'];
        }
    } else {
        array_push($errors, 'Something went wrong, Retry');
        $surname = $_POST['surname'];
        $firstname = $_POST['firstname'];
        $email = $_POST['email'];
        $othernames = $_POST['othernames'];
        $gender = $_POST['gender'];
        $denomination = $_POST['denomination'];
        $phone_number = $_POST['phone_number'];
        $password = $_POST['password'];
        $passwordConf = $_POST['passwordConf'];
    }
}




//Send mail after adding user

function updateUserMail($user)
{

    require(base_app . 'PHPMailer/src/Exception.php');
    require(base_app . 'PHPMailer/src/PHPMailer.php');
    require(base_app . 'PHPMailer/src/SMTP.php');

    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    try {
        //Server settings
        //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'oluwaseyitimm02@gmail.com';                     //SMTP username
        $mail->Password   = 'jizdzdhkwmvfyvya';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`


        $email = $user['email'];
        $phone_number = $user['phone_number'];
        $firstname = $user['firstname'];
        //Recipients
        $mail->setFrom('oluwaseyitimm02@gmail.com', 'Ekklesia');
        $mail->addAddress($email, $firstname);     //Add a recipient




        //Content
        $mail->isHTML(true);                                  //Set email format to HTML

       


        $mail->Subject = 'Account Update!!!';



        $mail->Body = "<h2>Hello, $firstname </h2>
        <h3>Your are getting this mail because an update was done your account.</h3><br /><br />
        
        <p>If the Update was not done by you kindly contact us for immediate actions</p><br /><br />
        ";




        $mail->send();



        //echo 'Message has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
function addUserMail($user)
{

    require(base_app . 'PHPMailer/src/Exception.php');
    require(base_app . 'PHPMailer/src/PHPMailer.php');
    require(base_app . 'PHPMailer/src/SMTP.php');

    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    try {
        //Server settings
        //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'oluwaseyitimm02@gmail.com';                     //SMTP username
        $mail->Password   = 'jizdzdhkwmvfyvya';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`


        $email = $user['email'];
        $phone_number = $user['phone_number'];
        $firstname = $user['firstname'];
        //Recipients
        $mail->setFrom('oluwaseyitimm02@gmail.com', 'Ekklesia');
        $mail->addAddress($email, $firstname);     //Add a recipient




        //Content
        $mail->isHTML(true);                                  //Set email format to HTML

        


        $mail->Subject = 'New Registration';



        $mail->Body = "<h2>Hello, $firstname </h2>
        <h3>Welcome onboard, you are now a user of The Ekklesia eSunday School .</h3><br /><br />";




        $mail->send();



        //echo 'Message has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}



//admin engines

if (isset($_POST['add-user'])) {

    if (isset($_POST['csrf_token']) && validateToken($_POST['csrf_token'])) {






        $_POST['verified'] = test_input(spaceRemove($_POST['verified']));
        $_POST['surname'] = test_input(spaceRemove($_POST['surname']));
        $_POST['firstname'] = test_input(spaceRemove($_POST['firstname']));
        $_POST['othernames'] = test_input(spaceRemove($_POST['othernames']));
        $_POST['email'] = test_input(spaceRemove($_POST['email']));
        $_POST['gender'] = test_input(spaceRemove($_POST['gender']));
        $_POST['admin'] = test_input(spaceRemove($_POST['admin']));
        $_POST['denomination'] = test_input(spaceRemove($_POST['denomination']));
        $_POST['phone_number'] = test_input(spaceRemove($_POST['phone_number']));
        $_POST['password'] = test_input($_POST['password']);
        $_POST['passwordConf'] = test_input($_POST['passwordConf']);

        $errors = validateUser($_POST);




        if (count($errors) === 0) {
            $user_number = $_POST['phone_number'];
            $user_email = $_POST['email'];
            $verify =  selectOne('users', ['phone_number' => $user_number]);
            $verify1 =  selectOne('users', ['email' => $user_email]);


            $_POST['verified'] = urlSaveDecode($_POST['verified']);

            $_POST['admin'] = urlSaveDecode($_POST['admin']);



            //if the validation of the inputs is error free
            if ($verify && empty($verify['email'])) {
                //if the the number exists but no account is associated with it !!!update

                //if the user has his or her number on the database but have not registered
                $formIndex = 'avatar';


                $filetype = ['jpg', 'png', 'webp', 'jpeg'];


                $file_s = selectOne('settings', ['id' => 1]);
                $filesize = $file_s['max_upload'];
                


                if (!empty($_FILES['avatar']['name'])) {
                    $file_name = time() . '_' . $_FILES['avatar']['name'];
                    $destination = "./uploads/" . $file_name;
                    $errors = validateFile($_FILES, $formIndex, $filetype, $filesize);
                    if (count($errors) == 0) {



                        $id = $verify['id'];





                        $_POST['avatar'] = $file_name;

                        $_POST['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);

                        $_POST['unique_id'] = bin2hex(random_bytes(16));

                        $unique =  $_POST['unique_id'];

                        $unique_id = selectOne('users', ['unique_id' => $unique]);

                        while ($unique_id) {
                            $_POST['unique_id'] = bin2hex(random_bytes(16));
                        }

                        unset($_POST['add-user'], $_POST['passwordConf'], $_POST['csrf_token']);


                        $user_id = update($table, $id, $_POST);

                        $result = move_uploaded_file($_FILES['avatar']['tmp_name'], $destination);
                        if ($user_id) {





                            $email = $_POST['email'];

                            $login = selectOne($table, ['email' => $email]);

                            

                            addUserMail($login);


                            $_SESSION['message'] = 'User Added successfully';
                            $_SESSION['type'] = 'success';


                            header("location: " . './users');
                            exit();
                        } else {
                            array_push($errors, "Failed to Upload Image");
                            $surname = $_POST['surname'];
                            $firstname = $_POST['firstname'];
                            $email = $_POST['email'];
                            $othernames = $_POST['othernames'];
                            $gender = $_POST['gender'];
                            $denomination = $_POST['denomination'];
                            $phone_number = $_POST['phone_number'];
                            $password = $_POST['password'];
                            $passwordConf = $_POST['passwordConf'];
                            
                                $admin = urlSaveDecode($_POST['admin']);
                        }
                    }
                } else {
                    array_push($errors, "Image Required");
                    $surname = $_POST['surname'];
                    $firstname = $_POST['firstname'];
                    $email = $_POST['email'];
                    $othernames = $_POST['othernames'];
                    $gender = $_POST['gender'];
                    $denomination = $_POST['denomination'];
                    $phone_number = $_POST['phone_number'];
                    $password = $_POST['password'];
                    $passwordConf = $_POST['passwordConf'];
                    
                                $admin = urlSaveDecode($_POST['admin']);
                }
            } elseif (!$verify && !$verify1) {


                //if there is no record of the number and email
                $formIndex = 'avatar';


                $filetype = ['jpg', 'png', 'webp', 'jpeg'];


                $file_s = selectOne('settings', ['id' => 1]);
                $filesize = $file_s['max_upload'];
                


                if (!empty($_FILES['avatar']['name'])) {
                    $file_name = time() . '_' . $_FILES['avatar']['name'];
                    $destination = "./uploads/" . $file_name;
                    $errors = validateFile($_FILES, $formIndex, $filetype, $filesize);
                    if (count($errors) == 0) {









                        $_POST['avatar'] = $file_name;

                        $_POST['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);

                        $_POST['unique_id'] = bin2hex(random_bytes(16));

                        $unique =  $_POST['unique_id'];

                        $unique_id = selectOne('users', ['unique_id' => $unique]);

                        while ($unique_id) {
                            $_POST['unique_id'] = bin2hex(random_bytes(16));
                        }

                        unset($_POST['add-user'], $_POST['passwordConf'], $_POST['csrf_token']);


                        $user_id = create($table, $_POST);

                        $result = move_uploaded_file($_FILES['avatar']['tmp_name'], $destination);
                        if ($user_id) {



                            $email = $_POST['email'];

                            $login = selectOne($table, ['email' => $email]);

                            

                            addUserMail($login);



                            $_SESSION['message'] = 'User Added successfully';
                            $_SESSION['type'] = 'success';


                            header("location: " . './users');
                            exit();
                        } else {
                            array_push($errors, "Failed to Upload Image");
                            $surname = $_POST['surname'];
                            $firstname = $_POST['firstname'];
                            $email = $_POST['email'];
                            $othernames = $_POST['othernames'];
                            $gender = $_POST['gender'];
                            $denomination = $_POST['denomination'];
                            $phone_number = $_POST['phone_number'];
                            $password = $_POST['password'];
                            $passwordConf = $_POST['passwordConf'];
                                $admin = urlSaveDecode($_POST['admin']);
                        }
                    }
                } else {
                    array_push($errors, "Image Required");
                    $surname = $_POST['surname'];
                    $firstname = $_POST['firstname'];
                    $email = $_POST['email'];
                    $othernames = $_POST['othernames'];
                    $gender = $_POST['gender'];
                    $denomination = $_POST['denomination'];
                    $phone_number = $_POST['phone_number'];
                    $password = $_POST['password'];
                    $passwordConf = $_POST['passwordConf'];
                    $admin = urlSaveDecode($_POST['admin']);
                    
                }
            } elseif ($verify && !empty($verify['email'])) {
                array_push($errors, "An account exists with the supplied credentials");
                $surname = $_POST['surname'];
                $firstname = $_POST['firstname'];
                $email = $_POST['email'];
                $othernames = $_POST['othernames'];
                $gender = $_POST['gender'];
                $denomination = $_POST['denomination'];
                $phone_number = $_POST['phone_number'];
                $password = $_POST['password'];
                $passwordConf = $_POST['passwordConf'];
                $admin = urlSaveDecode($_POST['admin']);
            } else {
                array_push($errors, "You are not allowed to Register this user");
                $surname = $_POST['surname'];
                $firstname = $_POST['firstname'];
                $email = $_POST['email'];
                $othernames = $_POST['othernames'];
                $gender = $_POST['gender'];
                $denomination = $_POST['denomination'];
                $phone_number = $_POST['phone_number'];
                $password = $_POST['password'];
                $passwordConf = $_POST['passwordConf'];
                $admin = urlSaveDecode($_POST['admin']);
            }
        } else {
            $surname = $_POST['surname'];
            $firstname = $_POST['firstname'];
            $email = $_POST['email'];
            $othernames = $_POST['othernames'];
            $gender = $_POST['gender'];
            $denomination = $_POST['denomination'];
            $phone_number = $_POST['phone_number'];
            $password = $_POST['password'];
            $passwordConf = $_POST['passwordConf'];
            $admin = urlSaveDecode($_POST['admin']);
        }
    } else {
        array_push($errors, 'Something went wrong, Retry');
        $surname = $_POST['surname'];
        $firstname = $_POST['firstname'];
        $email = $_POST['email'];
        $othernames = $_POST['othernames'];
        $gender = $_POST['gender'];
        $denomination = $_POST['denomination'];
        $phone_number = $_POST['phone_number'];
        $password = $_POST['password'];
        $passwordConf = $_POST['passwordConf'];
        $admin = urlSaveDecode($_POST['admin']);
    }
}



if (isset($_POST['edit-user'])) {

    if (isset($_POST['csrf_token']) && validateToken($_POST['csrf_token'])) {

        if (isset($_POST['unique_id'])) {

            $unique_id = $_POST['unique_id'];

            $check = selectOne($table, ['unique_id' => $unique_id]);

            if ($check) {
                if (!empty($_POST['verified'])) {

                    $_POST['verified'] = test_input(spaceRemove($_POST['verified']));
                } else {

                    $_POST['verified'] = 0;
                }

                $_POST['surname'] = test_input(spaceRemove($_POST['surname']));
                $_POST['firstname'] = test_input(spaceRemove($_POST['firstname']));
                $_POST['othernames'] = test_input(spaceRemove($_POST['othernames']));
                $_POST['email'] = test_input(spaceRemove($_POST['email']));
                $_POST['gender'] = test_input(spaceRemove($_POST['gender']));
                $_POST['admin'] = test_input(spaceRemove($_POST['admin']));
                $_POST['denomination'] = test_input(spaceRemove($_POST['denomination']));
                $_POST['phone_number'] = test_input(spaceRemove($_POST['phone_number']));
                $_POST['password'] = test_input($_POST['password']);
                $_POST['passwordConf'] = test_input($_POST['passwordConf']);

                $errors = validateUserUpdate($_POST);




                if (count($errors) === 0) {






                    $_POST['admin'] = urlSaveDecode($_POST['admin']);



                    $formIndex = 'avatar';


                    $filetype = ['jpg', 'png', 'webp', 'jpeg'];


                    $file_s = selectOne('settings', ['id' => 1]);
                    $filesize = $file_s['max_upload'];
                    


                    if (!empty($_FILES['avatar']['name'])) {
                        $file_name = time() . '_' . $_FILES['avatar']['name'];
                        $destination = "./uploads/" . $file_name;
                        $errors = validateFile($_FILES, $formIndex, $filetype, $filesize);
                        if (count($errors) == 0) {



                            $id = $check['id'];





                            $_POST['avatar'] = $file_name;

                            $_POST['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);





                            unset($_POST['edit-user'], $_POST['passwordConf'], $_POST['csrf_token'], $_SESSION['avatar']);


                            $user_id = update($table, $id, $_POST);




                            $file1 = $check['avatar'];
                            $path1 = (base_app . 'uploads/') . $file1;


                            if (file_exists($path1)) {
                                unlink($path1);
                            }

                            $result = move_uploaded_file($_FILES['avatar']['tmp_name'], $destination);
                            if ($user_id) {






                                $login = selectOne($table, ['id' => $id]);
                                updateUserMail($login);

                                $_SESSION['message'] = 'User Updated successfully';
                                $_SESSION['type'] = 'success';


                                header("location: " . './users');
                                exit();
                            } else {
                                array_push($errors, "Failed to Update User");
                                $surname = $_POST['surname'];
                                $firstname = $_POST['firstname'];
                                $email = $_POST['email'];
                                $othernames = $_POST['othernames'];
                                $gender = $_POST['gender'];
                                $denomination = $_POST['denomination'];
                                $phone_number = $_POST['phone_number'];
                                $password = $_POST['password'];
                                $passwordConf = $_POST['passwordConf'];
                                $id = $_POST['unique_id'];
                                $verified = urlSaveDecode($_POST['verified']);
                                $admin = urlSaveDecode($_POST['admin']);
                            }
                        }
                    } else {
                        $id = $check['id'];







                        $_POST['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);





                        unset($_POST['edit-user'], $_POST['passwordConf'], $_POST['csrf_token'], $_SESSION['avatar']);


                        $user_id = update($table, $id, $_POST);







                        if ($user_id) {






                            $login = selectOne($table, ['id' => $id]);
                            updateUserMail($login);

                            $_SESSION['message'] = 'User Updated successfully';
                            $_SESSION['type'] = 'success';


                            header("location: " . './users');
                            exit();
                        } else {
                            $_SESSION['message'] = 'Something Went Wrong';
                            $_SESSION['type'] = 'error';


                            header("location: " . './users');
                            exit();
                        }
                    }
                } else {
                    $surname = $_POST['surname'];
                    $firstname = $_POST['firstname'];
                    $email = $_POST['email'];
                    $othernames = $_POST['othernames'];
                    $verified = urlSaveDecode($_POST['verified']);
                    $admin = urlSaveDecode($_POST['admin']);
                    $gender = $_POST['gender'];
                    $denomination = $_POST['denomination'];
                    $phone_number = $_POST['phone_number'];
                    $password = $_POST['password'];
                    $passwordConf = $_POST['passwordConf'];
                    $id = $_POST['unique_id'];
                }
            } else {
                $_SESSION['message'] = 'Something went wrong while updating user';
                $_SESSION['type'] = 'error';
                header('location: ' . './users');
                exit();
            }
        } else {
            $_SESSION['message'] = 'Something went wrong while updating user';
            $_SESSION['type'] = 'error';
            header('location: ' . './users');
            exit();
        }
    } else {
        array_push($errors, 'Something went wrong, Retry');
        $surname = $_POST['surname'];
        $firstname = $_POST['firstname'];
        $email = $_POST['email'];
        $verified = urlSaveDecode($_POST['verified']);
                    $admin = urlSaveDecode($_POST['admin']);
        $othernames = $_POST['othernames'];
        $gender = $_POST['gender'];
        $denomination = $_POST['denomination'];
        $phone_number = $_POST['phone_number'];
        $password = $_POST['password'];
        $passwordConf = $_POST['passwordConf'];
    }
}







if (isset($_GET['del_id'])) {


    $unique_id = test_input(spaceRemove($_GET['del_id']));
    $unique_id = htmlentities($unique_id);
    $user = selectOne($table, ['unique_id' => $unique_id]);
    


    if ($user) {


        $image = $user['avatar'];
        $path = (base_app . 'uploads/') . $image;

        $id = $user['id'];

        $count = delete($table, $id);

        if ($count) {
            if (!empty($image) && file_exists($path)) {
                unlink($path);
    
                $_SESSION['message'] = 'User Deleted successfully with all data';
                $_SESSION['type'] = 'success';
    
    
                header("location: " . './users');
                exit();
            } else {
                $_SESSION['message'] = 'User Deleted successfully';
                $_SESSION['type'] = 'success';
    
    
                header("location: " . './users');
                exit();
            }
        }else{
            $_SESSION['message'] = 'User not Deleted';
            $_SESSION['type'] = 'error';


            header("location: " . './users');
            exit();
        }

        
    } else {
        $_SESSION['message'] = 'User Not found';
                $_SESSION['type'] = 'error';
    
    
                header("location: " . './users');
                exit();
        
    }
}



if (isset($_POST['add-number'])) {

    if (isset($_POST['csrf_token']) && validateToken($_POST['csrf_token'])) {

    $_POST['phone_number'] = test_input(spaceRemove(htmlentities($_POST['phone_number'])));

    

    $phone_number = $_POST['phone_number'];
    $user = selectOne($table, ['phone_number' => $phone_number]);
    unset($_POST['add-number']);


    $_POST['unique_id'] = bin2hex(random_bytes(16));

    $unique =  $_POST['unique_id'];

    $unique_id = selectOne('users', ['unique_id' => $unique]);

    while ($unique_id) {
        $_POST['unique_id'] = bin2hex(random_bytes(16));
    }

    if (!$phone_number) {
        array_push($errors, "Phone Number Required!");
        $phone_number = $_POST['phone_number'];
    }elseif ($phone_number && !preg_match("/^[0-9]+$/", $phone_number)) {
        array_push($errors, 'Check Your Phone Number');
        $phone_number = $_POST['phone_number'];
    }elseif ($phone_number && $user) {
        array_push($errors, "User Exists");
        $phone_number = $_POST['phone_number'];
    } else {

        unset($_POST['csrf_token']);
        
        $user_id = create($table, $_POST);

        $_SESSION['message'] = 'Phone Number Added successfully';
        $_SESSION['type'] = 'success';
    }

} else {
    array_push($errors, 'Something went wrong, Retry');
   
    $phone_number = $_POST['phone_number'];
   
}
}


/*
                        $_POST['unique_id'] = bin2hex(random_bytes(16));

                        $unique =  $_POST['unique_id'];

                        $unique_id = selectOne('users', ['unique_id' => $unique]);

                        while ($unique_id) {
                            $_POST['unique_id'] = bin2hex(random_bytes(16));
                        }*/
