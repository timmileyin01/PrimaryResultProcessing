<nav>
        <div class="container nav-container max-width">
            <a href="./" class="nav-logo">
                <img src="./admin/uploads/<?= $settings['image'] ?>">
                <h3><?= $settings['title'] ?></h3>
            </a>
            <div class="theme-toggler">
                <i class="fa-solid fa-sun active"></i>
                <i class="fa-solid fa-moon"></i>
            </div>
            <ul class="nav-items">
                <li><a href="./lessons">Lessons</a></li>
                <li><a href="./about">About</a></li>
                <li><a href="./faq">FAQs</a></li>
                <li><a href="#contact">Contact</a></li>

                <?php
                if(isset($_SESSION['id']) && isset($_SESSION['admin'])){?>

                <li class="nav-profile">
                    <div class="avatar">
                        <img src="./admin/assets/images/profile-1.jpg" alt="">
                    </div>
                    <ul>
                        <li><a href="./admin/">Dashboard</a></li>


                        <li><a href="./logout">Logout</a></li>
                    </ul>
                </li>

                <?php }else{
                    
               ?>

               
                <li><a href="signin">Signin</a></li>

                <?php } ?>

                <!---->


            </ul>
            <button id="open_nav-btn"><i class="fa-solid fa-bars"></i></button>
            <button id="close_nav-btn"><i class="fa-solid fa-xmark"></i></button>
        </div>
    </nav>