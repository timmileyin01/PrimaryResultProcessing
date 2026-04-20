<?php

function validateResult($result){
    $errors = array();

    if (empty($result['admin_no'])) {
        array_push($errors, 'Select Student');
    }
   
    if (empty($result['subject_id'])) {
        array_push($errors, "Select Subject");
    }
    if (empty($result['ca_score'])) {
        array_push($errors, "Enter C.A. Score");
    }
    if (empty($result['exam_score'])) {
        array_push($errors, "Enter Exam Score");
    }
   
    
    if (!empty($result['subject_id'])) {
        
        # code...
        $existingResult = selectOne('results', ['subject_id' => $result['subject_id'], 'admin_no' => $result['admin_no']]);
        if($existingResult) {
            array_push($errors, 'Result already exists');
        }
    }

   
    
    return $errors;
}


function validateResultUpdate($result){
    $errors = array();

   if (empty($result['admin_no'])) {
        array_push($errors, 'Select Student');
    }
   
    if (empty($result['subject_id'])) {
        array_push($errors, "Select Subject");
    }
    if (empty($result['ca_score'])) {
        array_push($errors, "Enter C.A. Score");
    }
    if (empty($result['exam_score'])) {
        array_push($errors, "Enter Exam Score");
    }


    if (!empty($result['subject_id'])) {
        # code...
        $existingResult = selectOne('results', ['subject_id' => $result['subject_id'], 'admin_no' => $result['admin_no']]);
       if($existingResult && $existingResult['id'] != $result['id']) {
           array_push($errors, 'Result already exists');
       }
    }
    return $errors;
}
