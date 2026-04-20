<?php

function validateLogin($user){
    $errors = array();

    if (empty($user['username'])) {
        array_push($errors, 'Email or Phone Number is required');
    }

    if (empty($user['password'])) {
        array_push($errors, 'Password required');
    }
    return $errors;
}





function validateUser($user){

    $errors = array();

    if (empty($user['surname'])) {
        array_push($errors, 'Surname is required');
    }

    if (empty($user['firstname'])) {
        array_push($errors, 'Firstname is required');
    }
    
    
    if ($user['firstname'] && !preg_match("/^[a-zA-Z- ']*$/", $user['firstname'])) {
        array_push($errors, 'Only letters and whitespaces allowed for Firstname');
    }
    if ($user['surname'] && !preg_match("/^[a-zA-Z- ']*$/", $user['surname'])) {
        array_push($errors, 'Only letters and whitespaces allowed for Surname');
    }
    if ($user['denomination'] && !preg_match("/^[a-zA-Z- ']*$/", $user['denomination'])){
        array_push($errors, 'Only letters and whitespaces allowed for Denomination');
    } 
    if ($user['othernames'] && !preg_match("/^[a-zA-Z- ']*$/", $user['othernames'])){
        array_push($errors, 'Only letters and whitespaces allowed for Othernames');
    } 
    if ($user['gender'] && !preg_match("/^[a-zA-Z- ']*$/", $user['gender'])) {
        array_push($errors, 'Only letters and whitespaces allowed Gender');
    }

    if (empty($user['denomination'])) {
        array_push($errors, 'Denomination is required');
    }


    

    if(empty($user['gender'])){
        array_push($errors, 'Select Gender');
    }

    if(empty($user['email'])){
        array_push($errors, 'Email is required');
    }elseif ($user['email'] && !filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
        array_push($errors, 'Check Your Email');
    }

    if(empty($user['phone_number'])){
        array_push($errors, 'Phone Number is required');
    }elseif ($user['phone_number'] && !preg_match("/^[0-9]+$/", $user['phone_number'])) {
        array_push($errors, 'Check Your Phone Number');
    }

    

    if(empty($user['password'])){
        array_push($errors, 'Password is required');
    }elseif($user['password'] && strlen($user['password']) < 6){
        array_push($errors, 'Password is too short (6+)');
    }elseif($user['password'] && strlen($user['password']) > 100){
        array_push($errors, 'Password is too long');
    }elseif($user['password'] && !preg_match("/^[a-zA-z0-9 ]+$/", $user['password'])){
        array_push($errors, 'Use only letters and numbers for your password');
    }


    if($user['passwordConf'] !== $user['password']){
        array_push($errors, 'Passwords do not match');
    }


    if (!empty($user['email'])) {
        $existingUser = selectOne('users', ['email' => $user['email']]);
       
   
    


        if($existingUser){
            array_push($errors, 'User Exists');
        }
    }

   

    

    return $errors;
}

function validateUserUpdate($user){

    $errors = array();

    if (empty($user['surname'])) {
        array_push($errors, 'Surname is required');
    }

    if (empty($user['firstname'])) {
        array_push($errors, 'Firstname is required');
    }
    
    
    if ($user['firstname'] && !preg_match("/^[a-zA-Z- ']*$/", $user['firstname'])) {
        array_push($errors, 'Only letters and whitespaces allowed for Firstname');
    }
    if ($user['surname'] && !preg_match("/^[a-zA-Z- ']*$/", $user['surname'])) {
        array_push($errors, 'Only letters and whitespaces allowed for Surname');
    }
    if ($user['denomination'] && !preg_match("/^[a-zA-Z- ']*$/", $user['denomination'])){
        array_push($errors, 'Only letters and whitespaces allowed for Denomination');
    } 
    if ($user['othernames'] && !preg_match("/^[a-zA-Z- ']*$/", $user['othernames'])){
        array_push($errors, 'Only letters and whitespaces allowed for Othernames');
    } 
    if ($user['gender'] && !preg_match("/^[a-zA-Z- ']*$/", $user['gender'])) {
        array_push($errors, 'Only letters and whitespaces allowed Gender');
    }

    if (empty($user['denomination'])) {
        array_push($errors, 'Denomination is required');
    }


    

    if(empty($user['gender'])){
        array_push($errors, 'Select Gender');
    }

    if(empty($user['email'])){
        array_push($errors, 'Email is required');
    }elseif ($user['email'] && !filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
        array_push($errors, 'Check Your Email');
    }

    if(empty($user['phone_number'])){
        array_push($errors, 'Phone Number is required');
    }elseif ($user['phone_number'] && !preg_match("/^[0-9]+$/", $user['phone_number'])) {
        array_push($errors, 'Check Your Phone Number');
    }

    

    if(empty($user['password'])){
        array_push($errors, 'Password is required');
    }elseif($user['password'] && strlen($user['password']) < 6){
        array_push($errors, 'Password is too short (6+)');
    }elseif($user['password'] && strlen($user['password']) > 100){
        array_push($errors, 'Password is too long');
    }elseif($user['password'] && !preg_match("/^[a-zA-z0-9 ]+$/", $user['password'])){
        array_push($errors, 'Use only letters and numbers for your password');
    }


    if($user['passwordConf'] !== $user['password']){
        array_push($errors, 'Passwords do not match');
    }

    
    $existingUser = selectOne('users', ['email' => $user['email']]);
    $existingUser1 = selectOne('users', ['phone_number' => $user['phone_number']]);
    


    if($existingUser){
        if ($existingUser['unique_id'] != $user['unique_id']) {
            array_push($errors, 'User exists');
        }
        
    }
    
    if($existingUser1){
        if ($existingUser1['unique_id'] != $user['unique_id']) {
            array_push($errors, 'User exists');
        }
        
    }

    

    return $errors;
}





function validateRegister($user){

    $errors = array();

    if (empty($user['surname'])) {
        array_push($errors, 'Surname is required');
    }

    if (empty($user['firstname'])) {
        array_push($errors, 'Firstname is required');
    }
    
    
    if ($user['firstname'] && !preg_match("/^[a-zA-Z- ']*$/", $user['firstname'])) {
        array_push($errors, 'Only letters and whitespaces allowed for Firstname');
    }
    if ($user['surname'] && !preg_match("/^[a-zA-Z- ']*$/", $user['surname'])) {
        array_push($errors, 'Only letters and whitespaces allowed for Surname');
    }
    if ($user['denomination'] && !preg_match("/^[a-zA-Z- ']*$/", $user['denomination'])){
        array_push($errors, 'Only letters and whitespaces allowed for Denomination');
    } 
    if ($user['othernames'] && !preg_match("/^[a-zA-Z- ']*$/", $user['othernames'])){
        array_push($errors, 'Only letters and whitespaces allowed for Othernames');
    } 
    if ($user['gender'] && !preg_match("/^[a-zA-Z- ']*$/", $user['gender'])) {
        array_push($errors, 'Only letters and whitespaces allowed Gender');
    }

    if (empty($user['denomination'])) {
        array_push($errors, 'Denomination is required');
    }


    

    if(empty($user['gender'])){
        array_push($errors, 'Select Gender');
    }

    if(empty($user['email'])){
        array_push($errors, 'Email is required');
    }elseif ($user['email'] && !filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
        array_push($errors, 'Check Your Email');
    }

    if(empty($user['phone_number'])){
        array_push($errors, 'Phone Number is required');
    }elseif ($user['phone_number'] && !preg_match("/^[0-9]+$/", $user['phone_number'])) {
        array_push($errors, 'Check Your Phone Number');
    }

    

    if(empty($user['password'])){
        array_push($errors, 'Password is required');
    }elseif($user['password'] && strlen($user['password']) < 6){
        array_push($errors, 'Password is too short (6+)');
    }elseif($user['password'] && strlen($user['password']) > 100){
        array_push($errors, 'Password is too long');
    }elseif($user['password'] && !preg_match("/^[a-zA-z0-9 ]+$/", $user['password'])){
        array_push($errors, 'Use only letters and numbers for your password');
    }


    if($user['passwordConf'] !== $user['password']){
        array_push($errors, 'Passwords do not match');
    }


    if (!empty($user['email'])) {
        $existingUser = selectOne('users', ['email' => $user['email']]);
   
    


        if($existingUser){
            array_push($errors, 'User Exists');
        }
    }
    
   

    

    return $errors;
}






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