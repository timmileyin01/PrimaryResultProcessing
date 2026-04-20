<?php

function validateSubject($subject){
    $errors = array();

    if (empty($subject['subject'])) {
        array_push($errors, 'Subject is required');
    }
    

    $existingSubject = selectOne('subjects', ['subject' => $subject['subject']]);
    if($existingSubject) {
        array_push($errors, 'Subject already exists');
    }
    return $errors;
}


function validateSubjectUpdate($subject){
    $errors = array();

    if (empty($subject['subject'])) {
        array_push($errors, 'Subject is required');
    }
    

    $existingSubject = selectOne('subjects', ['subject' => $subject['subject']]);
    
    
    if($existingSubject && $existingSubject['id'] != $subject['id']){
        array_push($errors, 'Subject already exists');
        
    }
    return $errors;
}
