<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BCC Web Development</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="utility-bar">
        <span>Mon-Sat, 8AM - 10PM</span>
        <span>Call: +63 951 137 5498</span>
    </div>

    <header>
        <div class="logo"><h1>BCC</h1></div>
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#faculty">Faculty</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section id="about">
        <h2>About BCC</h2>
        <div class="about-container">
            <div class="about-img">
                <img src="BCC-building.png" alt="BCC Building">
            </div>
            <div class="about-text">
                <p>Binalbagan Catholic College is committed to providing quality education and Christ-centered formation to the 21st-century learner.</p>
            </div>
        </div>
    </section>

    <section id="faculty">
        <h2>Our Faculty</h2>
        <div class="faculty-list">
            <div class="faculty-card">
                <strong>Mr. Eghert Mijares</strong> - IT Department
            </div>
            <div class="faculty-card">
                <strong>Mrs. Eulalia Dagunan</strong> - IT Department
            </div>
            <div class="faculty-card">
                <strong>Mrs. Lovelight Villanueva</strong> - IT Department
            </div>
            <div class="faculty-card">
                <strong>Mr. Joerob Cornelio</strong> - IT Department
            </div>
            <div class="faculty-card">
                <strong>Mr. Rustom Padios</strong> - Education Department
            </div>
        </div>
    </section>

    <section id="contact">
        <h2>Contact Us</h2>
        <form action="process.php" method="POST" class="contact-form">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
            <button type="submit" style="background: #001f3f; color: white; padding: 15px; cursor: pointer;">Send Message</button>
        </form>
    </section>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> All Copyrights Reserved to BCC</p>
    </footer>

</body>
</html>