<?php
include './admin/constants.php';
include './admin/controllers/results.php';
include './includes/header.php';

/*
$sql = "SELECT * FROM `lessons` WHERE `published` = 1 ORDER BY `id` DESC LIMIT 0, 7";
$stmt = $conn->prepare($sql);
$stmt->execute();

$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
*/

?>

<!--navigation-->
<?php include './includes/topNav.php'; ?>
<!--end of navigation bar-->


 <!--welcome section-->
 <section id="home">
        <div class="sub-home max-width">
            <h2>Welcome</h2>
            <p><?= $settings['description'] ?></p>
            <a href="check-result.php" class="btn-special">Check Result</a>
        </div>
    </section>








<script src="./js/main.js"></script>
<script src="./js/theme-toggler.js"></script>
</body>

</html>