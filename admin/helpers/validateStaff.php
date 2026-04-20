<?php



function validateLogin($staff){
    $errors = array();

    if (empty($staff['staff_id'])) {
        array_push($errors, 'Staff no. is required');
    }

    if (empty($staff['password'])) {
        array_push($errors, 'Password required');
    }
    return $errors;
}





function validateStaff($staff){

    $errors = array();

    if (empty($staff['name'])) {
        array_push($errors, 'Name is required');
    }

    if(empty($staff['staff_id'])){
        array_push($errors, 'Staff ID is required');
    }

    if(empty($staff['p_no'])){
        array_push($errors, 'Phone Number is Required');
    }

    if(empty($staff['email'])){
        array_push($errors, 'Email is required');
    }

    if(empty($staff['password'])){
        array_push($errors, 'Password is required');
    }
    if(empty($staff['admin'])){
        array_push($errors, 'Role is required');
    }

    

    if(strlen($staff['password']) < 6){
        array_push($errors, 'Password is too short (6+)');
    }

    if($staff['passwordConf'] && $staff['passwordConf'] !== $staff['password']){
        array_push($errors, 'Passwords do not match');
    }

    $existingStaff = selectOne('staff', ['email' => $staff['email']]);
    $existingStaff1 = selectOne('staff', ['staff_id' => $staff['staff_id']]);
    


    if($existingStaff || $existingStaff1){
        array_push($errors, 'Staff exists');
    }

    

    return $errors;
}

function validateStaffUpdate($staff){

    $errors = array();

    if (empty($staff['name'])) {
        array_push($errors, 'Name is required');
    }

    if(empty($staff['staff_id'])){
        array_push($errors, 'Staff ID is required');
    }

    if(empty($staff['p_no'])){
        array_push($errors, 'Phone Number is Required');
    }

    if(empty($staff['email'])){
        array_push($errors, 'Email is required');
    }

    if(empty($staff['password'])){
        array_push($errors, 'Password is required');
    }
    if(empty($staff['admin'])){
        array_push($errors, 'Role is required');
    }

    

    if(strlen($staff['password']) < 6){
        array_push($errors, 'Password is too short (6+)');
    }

    if($staff['passwordConf'] && $staff['passwordConf'] !== $staff['password']){
        array_push($errors, 'Passwords do not match');
    }

    
    $existingStaff = selectOne('staff', ['email' => $staff['email']]);
    $existingStaff1 = selectOne('staff', ['staff_id' => $staff['staff_id']]);
    


    if($existingStaff && $existingStaff['id'] != $staff['id']){
        array_push($errors, 'Staff exists');
    }elseif ($existingStaff1 && $existingStaff1['id'] != $staff['id']) {
        array_push($errors, 'Staff exists');
    }

    

    return $errors;
}


/*

function validateRegister($staff){

    $errors = array();

    if (empty($staff['surname'])) {
        array_push($errors, 'Surname is required');
    }

    if(empty($staff['firstname'])){
        array_push($errors, 'Firstname is required');
    }

    if(strlen($staff['id_number']) > 10){
        array_push($errors, 'staffname must not be more 10 Characters');
    }

    if(empty($staff['gender'])){
        array_push($errors, 'Select Gender');
    }

    if(empty($staff['email'])){
        array_push($errors, 'Email is required');
    }

    if(empty($staff['password'])){
        array_push($errors, 'Password is required');
    }


    if(strlen($staff['password']) < 6){
        array_push($errors, 'Password is too short (6+)');
    }

    if(!preg_match("/^[\w\-]+@[\w\-]+.[\w\-]+$/", $staff['email'])){
        array_push($errors, 'Invalid Email');
    }

    if($staff['passwordConf'] !== $staff['password']){
        array_push($errors, 'Passwords do not match');
    }

    

    return $errors;
}

*/






function validateFile($file, $formIndex, $filetype, $filesize){
    $errors = array();

    $thumbnail = $file[$formIndex];
    
    $time = time(); //to make each image name unique
    $thumbnail_name = $time . $thumbnail['name'];
    $thumbnail_tmp_name = $thumbnail['tmp_name'];
    
    

    $allowed_files = $filetype;
    $extension = explode('.', $thumbnail_name);
    
    $extension = end($extension);

    if(!in_array($extension, $allowed_files)) {
        array_push($errors, 'Only jpg, jpeg, webp, png files allowed');
    }

    if ($thumbnail['size'] > $filesize) {
        array_push($errors, 'file is too large');
    }

    return $errors;
}