    <!--footer-->
    <div id="footer">
    <div class="main-widgets">
        <div class="widget-1">
            <h3>About <?= $settings['title'] ?></h3>
            <p><?= $settings['description'] ?></p>
        </div>
        <div class="widget-2">
            <h3>Quick-links</h3>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Lessons</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="#">FAQs</a></li>
            </ul>
        </div>
        <div class="widget-3" id="contact">
            <h3>Send a Message</h3>
            <form action="index.php" method="post">
                <input type="text" name="name" placeholder="Enter your name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <textarea rows="4" name="message" placeholder="Your Message..." required></textarea>
                <button type="submit" name="send" class="btn">Send</button>
            </form>
        </div>
    </div>
    <div class="copyright">
        <small class="text-muted">Developed by</small>
        <a href="#">Timmy</a>
    </div>
</div>