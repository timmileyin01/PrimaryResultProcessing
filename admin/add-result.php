<?php
include './constants.php';
include './controllers/results.php';
include './includes/formHeader.php';

if (isset($_POST['add-res_id'])){
    $_SESSION['add-res_id'] = $_POST['add-res_id'];
    $_SESSION['res_id'] = $_POST['res_id'];
}


if (isset($_POST['complete'])) {
    unset($_SESSION['add-res_id'], $_SESSION['res_id'] );
    header('location: ' . './results');
        exit();
}

?>
<div class="theme-form">
    <div>
        <a href="./results" class="btn">Home</a>
    </div>
    <div class="theme-toggler margin-top">
        <i class="fa-solid fa-sun active"></i>
        <i class="fa-solid fa-moon"></i>
    </div>
</div>
<div class="container form-pages">


    <div class="form">
        <?php include './helpers/formErrors.php'; ?>
        <?php include './includes/messages.php'; ?>
        <form action="add-result" method="post">
            <h2>Result Adder</h2>
            <?php if (isset($_SESSION['add-res_id'])) {
                $id = $_SESSION['res_id'];
                $student = selectOne('students', ['id' => $id]);
            ?>
                <h3>Add Result for <span style="color: green;"> <?= $student['fname'] . ' ' . $student['mname'] . ' ' . $student['sname'] ?> : </span> <span style="color: red;"><?= $student['admin_no'] ?></span> </h3>

                <input type="hidden" name="admin_no" value="<?= $student['admin_no'] ?>">


            <?php } else { ?>
                <select name="admin_no">
                    <option value="">Select Student...</option>

                    <?php
                    $students = selectAll('students');



                    foreach ($students as $key => $row) : ?>
                        <?php if (!empty($admin_no) && $admin_no == $row['admin_no']) : ?>
                            <option selected value="<?= $row['admin_no']; ?>"><?= $row['fname'] . ' ' . $row['mname'] . ' ' . $row['sname']; ?></option>
                        <?php else : ?>
                            <option value="<?= $row['admin_no']; ?>"><?= $row['fname'] . ' ' . $row['mname'] . ' ' . $row['sname']; ?></option>
                        <?php endif; ?>
                    <?php endforeach; ?>

                </select>


            <?php } ?>
            <select name="subject_id" id="">
                <option value="">Select Subject</option>
                <?php
                $subjects = selectAll('subjects');

                foreach ($subjects as $key => $row) : ?>
                    <?php if (!empty($subject_id) && $subject_id == $row['id']) : ?>
                        <option selected value="<?= $row['id']; ?>"><?= $row['subject']; ?></option>
                    <?php else : ?>
                        <option value="<?= $row['id']; ?>"><?= $row['subject']; ?></option>
                    <?php endif; ?>
                <?php endforeach; ?>

            </select>
            
            <input type="number" name="ca_score" value="<?= $ca_score ?>" placeholder="Enter C.A. Score">
            <input type="number" name="exam_score" value="<?= $exam_score ?>" placeholder="Enter Exam Score">
            <div>
                <button type="submit" name="add-result" class="btn">Add Result</button>
            </div>
            
        </form>
        <form action="add-result" method="post">
            <button type="submit" name="complete" class="btn">Complete</button>
        </form>
    </div>
</div>

<!--links to js-->
<script src="./assets/js/main.js"></script>
<script src="./assets/js/theme-toggler.js"></script>

<script>
    tinymce.init({
        selector: '#editor',
        plugins: 'ai tinycomments mentions anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount checklist mediaembed casechange export formatpainter pageembed permanentpen footnotes advtemplate advtable advcode editimage tableofcontents mergetags powerpaste tinymcespellchecker autocorrect a11ychecker typography inlinecss',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | align lineheight | tinycomments | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        mergetags_list: [{
                value: 'First.Name',
                title: 'First Name'
            },
            {
                value: 'Email',
                title: 'Email'
            },
        ],
        ai_request: (request, respondWith) => respondWith.string(() => Promise.reject("See docs to implement AI Assistant"))
    });
</script>


</body>

</html>