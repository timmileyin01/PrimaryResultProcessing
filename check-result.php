<?php
include './admin/constants.php';
include './admin/controllers/results.php';
include './includes/formHeader.php';

$errors = array();

$admin_no = "";

function validateResultCheck($result){
    $errors = array();
    if (empty($result['admin_no'])) {
        array_push($errors, "Select Student");
    }
   
    
    return $errors;
}

if(isset($_POST['check-result'])){
    $errors = validateResultCheck($_POST);
    if (count($errors) === 0) {
        $_SESSION['admin_no'] = $_POST['admin_no']; 
        


        header("location: " . './result');
        exit();
    }else {
        $admin_no = $_POST['admin_no'];
       
    }
}

?>

<div class="theme-form">
    <div>
        <a href="./" class="btn">Home</a>
    </div>
    <div class="theme-toggler margin-top">
        <i class="fa-solid fa-sun active"></i>
        <i class="fa-solid fa-moon"></i>
    </div>
</div>



    <div class="container form-pages">
        <div class="form">
        <?php include (base_app . "helpers/formErrors.php"); ?>
            <form action="check-result.php" method="post">
                <h2>Check Your Result</h2>
                <select name="admin_no">
                    <option value="">Select Student...</option>
                    <?php 
                    $students = selectAll('students');
                    
                    foreach ($students as $key => $row): ?>
                        <?php if (!empty($admin_no) && $admin_no == $row['admin_no']): ?>
                            <option selected value="<?= $row['admin_no']; ?>"><?= $row['sname'] . ' '. $row['fname'] . ' ' . $row['mname']; ?></option>
                        <?php else: ?>
                            <option value="<?= $row['admin_no']; ?>"><?= $row['sname'] . ' '. $row['fname'] . ' ' . $row['mname']; ?></option>
                        <?php endif; ?>
                    <?php endforeach; ?>

                </select>

                
                <div>
                    <button type="submit" name="check-result" class="btn">Check Result</button>
                </div>
                
            </form>
        </div>
    </div>
    


<script src="./js/main.js"></script>
    <script src="./js/theme-toggler.js"></script>
</body>
</html>