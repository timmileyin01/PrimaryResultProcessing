<?php
include './admin/constants.php';
include './admin/controllers/login.php';
include './includes/loginHeader.php';

?>

<div class="theme-form">
    <div>
        <a href="./subjects" class="btn">Home</a>
    </div>
    <div class="theme-toggler margin-top">
        <i class="fa-solid fa-sun active"></i>
        <i class="fa-solid fa-moon"></i>
    </div>
</div>

    <div class="container form-pages">
        <div class="form">
        <?php include ("./admin/helpers/formErrors.php"); ?>
            <form action="login" method="post">
                <h2>Login</h2>
                <input type="text" name="id_number" placeholder="Enter Your Staff ID">
                <input type="password" name="password" placeholder="Enter Your Password">
                <div>
                    <button type="submit" name="login" class="btn">Login</button>
                </div>
            </form>
        </div>
    </div>
   

    <script src="./js/main.js"></script>
    <script src="./js/theme-toggler.js"></script>
</body>
</html>