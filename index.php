<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Difference Gears</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("header.php"); ?>

    <main>
        <section class="hero fade-in">
            <div class="hero-content">
                <h1>Difference Gears</h1>
                <p>High-performance automotive care.</p>
                <a href="#about" class="btn red-btn">Learn More</a>
            </div>
        </section>

        <section class="about-summary fade-in" id="about">
            <div class="about-text">
                <h2>Our Mission</h2>
                <p>At Difference Gears, we're dedicated to providing expert automotive services and parts to keep your vehicle running at its best. We believe in transparency, quality, and a commitment to our customers that goes beyond the garage.</p>
                <a href="about.php" class="btn red-btn">Meet the Team</a>
            </div>
        </section>

        <section class="services fade-in">
            <h2>Our Services</h2>
            <div class="service-list">
                <div class="service fade-in">
                    <i class="fas fa-wrench"></i>
                    <h3>Car Maintenance</h3>
                    <p>Regular check-ups and maintenance to keep your car running smoothly.</p>
                </div>
                <div class="service fade-in">
                    <i class="fas fa-laptop-code"></i>
                    <h3>Engine Diagnostics</h3>
                    <p>Advanced tools to quickly identify and fix engine issues.</p>
                </div>
                <div class="service fade-in">
                    <i class="fas fa-cogs"></i>
                    <h3>Custom Upgrades</h3>
                    <p>Performance and aesthetic upgrades tailored to your needs.</p>
                </div>
            </div>
            <a href="shop.php" class="btn red-btn">Explore Products</a>
        </section>

        <section class="contact-section fade-in" id="contact">
            <h2>Contact Us</h2>
            <form action="contact_form.php" method="POST" class="contact-form">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn red-btn">Send Message</button>
            </form>
        </section>

    </main>
    <?php include("footer.php"); ?>
</body>
</html>