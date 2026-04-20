<?php include './constants.php'; 
include './controllers/settings.php';
include './includes/formHeader.php'; 
?>

    <div class="container form-pages">
        <div class="form">
            <h2>Website Setup</h2>
            
            <form action="setup.php" method="post" enctype="multipart/form-data">
                               
                <div class="form-control">
                    <h3>Site title</h3>
                    <input name="site_title" value="<?= $settings['site_title'] ?>" type="text">
                </div>
                <div class="form-control">
                    <h3>Site logo</h3>
                    
                <img src="<?= './uploads/' . $settings['site_logo'] ?>">
                
                    <input name="site_logo" type="file">
                </div>
                <div class="form-control">
                <h3>Site description</h3>
                    <textarea name="site_description" rows="5" placeholder="site description"><?= $settings['site_description'] ?></textarea>
                </div>
                <div class="form-control">
                    <h3>Max-upload size (Select one if you wish to Update)</h3>
                    <select name="max_upload">
                        <option value="">Max upload size</option>
                        <option value="200000">200kb</option>
                        <option value="500000">500kb</option>
                        <option value="1000000">1mb</option>
                        <option value="2000000">2mb</option>
                        <option value="5000000">5mb</option>
                        <option value="10000000">10mb</option>
                        <option value="15000000">15mb</option>
                        <option value="20000000">20mb</option>
                        <option value="25000000">25mb</option>
                        <option value="30000000">30mb</option>
                    </select>
                </div>
                <div>
                    <button type="submit" name="update" class="btn">Update</button>
                </div>
            </form>
        </div>
    </div>
   
              



    <!--links to js-->
    <script src="./assets/js/main.js"></script>
    <script src="./assets/js/theme-toggler.js"></script>
</body>
</html>