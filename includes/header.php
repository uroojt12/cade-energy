<!-- header -->
<header class="ease">
    <div class="contain">
        <div class="logo">
            <a href="index.php" style="display:block;">
                <img src="images/logo-1.png" alt="">
            </a>
        </div>
        <div class="toggle">
            <span></span>
        </div>
        <nav class="ease">
            <div nav>
                <ul id="nav">
                    <li>
                        <a class="<?= ($page == 'index' || $page == '') ? 'active' : '' ?>" href="index.php">Home</a>
                    </li>
                    <li>
                        <a href="about.php" class="<?= ($page == 'about') ? 'active' : '' ?>">About
                        </a>
                    </li>
                    <li>
                        <a href="service.php" class="<?= ($page == 'service') ? 'active' : '' ?>">Services
                        </a>
                    </li>
                </ul>
                <div id="cta">
                    <a href="contact.php" class="side-btn" data-content="Contact Us"
                        class="<?= ($page == 'contact') ? 'active' : '' ?>">
                        <span>Contact Us</span>
                    </a>
                </div>
            </div>
        </nav>
    </div>
</header>