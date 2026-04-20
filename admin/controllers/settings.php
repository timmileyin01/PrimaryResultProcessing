<?php


include(base_app . "database/db.php");

$site_title = "";
$site_description = "";
$max_upload = "";

$table = 'settings';

$records = selectAll($table);

function validateFile($file, $formIndex, $filetype, $filesize)
{
    $errors = array();

    $thumbnail = $file[$formIndex];

    $time = time(); //to make each image name unique
    $thumbnail_name = $time . $thumbnail['name'];
    $thumbnail_tmp_name = $thumbnail['tmp_name'];



    $allowed_files = $filetype;
    $extension = explode('.', $thumbnail_name);

    $extension = end($extension);

    if (!in_array($extension, $allowed_files)) {
        array_push($errors, 'Only jpg, jpeg, webp, png files allowed');
    }

    if ($thumbnail['size'] > $filesize) {
        array_push($errors, 'file is too large');
    }

    return $errors;
}

$errors = array();

if (isset($_POST['update'])) {

    $id = 1;


    if (empty($_POST['site_title'])) {
        array_push($errors, 'Title is required');
    } elseif (empty($_POST['site_description'])) {
        array_push($errors, 'Description is required');
    } else {

        unset($_POST['update']);

        $formIndex = 'site_logo';


        $filetype = ['jpg', 'png', 'webp', 'jpeg'];



        $file_s = selectOne($table, ['id' => $id]);
        $filesize = $file_s['max_upload'];








        if (count($errors) === 0) {


            if (!empty($_FILES['site_logo']['name'])) {
                $file_name = time() . '_' . $_FILES['site_logo']['name'];
                $destination = "./uploads/" . $file_name;
                $errors = validateFile($_FILES, $formIndex, $filetype, $filesize);

                if (count($errors) == 0) {
                    if (empty($_POST['max_upload'])) {
                        $_POST['max_upload'] = $filesize;
                    }

                    $post = selectOne($table, ['id' => 1]);



                    $image = $post['site_logo'];
                    $path = (base_app . 'uploads/') . $image;





                    if ($path) {
                        unlink($path);
                        $result = move_uploaded_file($_FILES['site_logo']['tmp_name'], $destination);

                        if ($result) {
                            $_POST['site_logo'] = $file_name;
                           // dd($_POST);
                            $user_id = update($table, $id, $_POST);
                            $_SESSION['message'] = 'Settings Updated successfully';
                            $_SESSION['type'] = 'success';
                            header('location: ' . './settings');
                            exit();
                        } else {
                            array_push($errors, "Failed to Upload Site Logo");
                            $name = $_POST['site_title'];
                            $description = $_POST['site_description'];
                            $max_upload = $_POST['max_upload'];
                            $image = $file_name;
                        }
                    }
                } else {
                    $name = $_POST['site_title'];
                    $description = $_POST['site_description'];
                    $max_upload = $_POST['max_upload'];
                    $image = $file_name;
                }
            } else {

               // dd($_POST);
               if (empty($_POST['max_upload'])) {
                $_POST['max_upload'] = $filesize;
            }
                $user_id = update($table, $id, $_POST);
                $_SESSION['message'] = 'Settings Updated successfully';
                $_SESSION['type'] = 'success';
                header('location: ' . './settings');
                exit();
            }
        }
    }
}


$settings = selectOne($table, ['id' => 1]);
