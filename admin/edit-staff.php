<?php 
include './constants.php';
include './controller/staff.php';
include './includes/add-headers.php';

?>


<div class="container">

    
        <div class="form">
        <?php include (base_app . "helpers/formErrors.php"); ?>
            <form action="edit-staff.php" enctype="multipart/form-data" method="post">
                <h2>Edit Staff</h2>
                <input type="hidden" name="id" value="<?= $id ?>">
                <input type="text" name="staff_id" value="<?= $staff_id ?>" placeholder="Enter Staff ID">
                <input type="text" name="name" value="<?= $name ?>" placeholder="Enter Staff Name">
                <input type="text" name="email" value="<?= $email ?>" placeholder="Enter Staff Email">
                <input type="text" name="p_no" value="<?= $p_no ?>" placeholder="Enter Staff Mobile Number">
                <select name="admin" id="sort-item2">
                <?php if ($admin == 'result_staff') : ?>
                    <option selected value="1">Staff</option>
                    <option value="2">Admin</option>
                <?php elseif ($admin == 'result_admin') : ?>
                    <option value="1">Staff</option>
                    <option selected value="2">Admin</option>
                <?php else : ?>
                    <option value="1">Staff</option>
                    <option value="2">Admin</option>
                <?php endif; ?>
                </select>
                
                <div class="form-control">
                    <h3>Staff Image</h3>
                    <input type="file" name="avatar" id="">     
                    
                </div>
                <input type="password" name="password" value="<?= $password ?>" placeholder="Enter Staff Password">
                <input type="password" name="passwordConf" value="<?= $passwordConf ?>" placeholder="Re-enter Staff Password">
                <div>
                    <button type="submit" name="update-btn" class="btn">Update Staff</button>
                </div>
            </form>
        </div>
    </div>


    <?php include "../includes/footer.php" ?>