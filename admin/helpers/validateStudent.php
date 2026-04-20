<?php





function validateStudent($student){

    $errors = array();

    if (empty($student['sname'])) {
        array_push($errors, 'Surname is required');
    }

    if(empty($student['fname'])){
        array_push($errors, 'Firstname is required');
    }

    if(empty($student['admin_no'])){
        array_push($errors, 'Admin No is Required');
    }

   

    
    if(empty($student['gender'])){
        array_push($errors, 'Gender is required');
    }
    

    

    
    $existingStudent = selectOne('students', ['admin_no' => $student['admin_no']]);
    


    if($existingStudent){
        array_push($errors, 'student exists');
    }

    

    return $errors;
}

function validateStudentUpdate($student){

    $errors = array();

    if (empty($student['sname'])) {
        array_push($errors, 'Surname is required');
    }

    if(empty($student['fname'])){
        array_push($errors, 'Firstname is required');
    }

    if(empty($student['admin_no'])){
        array_push($errors, 'Admin No. is Required');
    }

    if(empty($student['gender'])){
        array_push($errors, 'Gender is required');
    }
    

      

       
    $existingStudent = selectOne('students', ['admin_no' => $student['admin_no']]);
    


    if($existingStudent && $existingStudent['id'] != $student['id']){
        array_push($errors, 'student exists');
    }

    

    return $errors;
}


/*

function validateRegister($student){

    $errors = array();

    if (empty($student['surname'])) {
        array_push($errors, 'Surname is required');
    }

    if(empty($student['firstname'])){
        array_push($errors, 'Firstname is required');
    }

    if(strlen($student['id_number']) > 10){
        array_push($errors, 'studentname must not be more 10 Characters');
    }

    if(empty($student['gender'])){
        array_push($errors, 'Select Gender');
    }

    if(empty($student['email'])){
        array_push($errors, 'Email is required');
    }

    if(empty($student['password'])){
        array_push($errors, 'Password is required');
    }


    if(strlen($student['password']) < 6){
        array_push($errors, 'Password is too short (6+)');
    }

    if(!preg_match("/^[\w\-]+@[\w\-]+.[\w\-]+$/", $student['email'])){
        array_push($errors, 'Invalid Email');
    }

    if($student['passwordConf'] !== $student['password']){
        array_push($errors, 'Passwords do not match');
    }

    

    return $errors;
}

*/






