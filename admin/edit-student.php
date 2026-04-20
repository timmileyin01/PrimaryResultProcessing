<?php 
include './constants.php';
include './controllers/students.php';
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
            <form action="edit-student" enctype="multipart/form-data" method="post">
                <h2>Edit Student</h2>
                <input type="hidden" name="id" value="<?= $id ?>">
                <input type="text" name="admin_no" value="<?= $admin_no ?>" placeholder="Enter Student Admin No.">
                <input type="text" name="fname" value="<?= $fname ?>" placeholder="Enter Student Firstname">
                <input type="text" name="mname" value="<?= $mname ?>" placeholder="Enter Student Middlename">
                <input type="text" name="sname" value="<?= $sname ?>" placeholder="Enter Student Surname">
                
                <select name="gender" id="">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                
                <div>
                    <button type="submit" name="update-btn" class="btn">Update Student</button>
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