<?php
include './constants.php';
include './controllers/results.php';
include './includes/formHeader.php';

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
        <form action="edit-result" method="post">
            <h2>Edit Result</h2>
            <?php $student = selectOne('students', ['admin_no' => $admin_no]) ?>
            <h3>Edit Result of <span style="color: green;"><?= $student['fname'] . ' ' . $student['mname'] . ' ' . $student['sname']; ?> : </span> <span style="color: red;"><?= $admin_no ?></span> </h3>
            <input type="hidden" name="id" value="<?= $_SESSION['re_id'] ?>">
            <input type="hidden" name="admin_no" value="<?= $admin_no ?>">
           
            <select name="subject_id" id="">
                <option value="">Select Course</option>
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
                <button type="submit" name="update-btn" class="btn">Update Result</button>
            </div>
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