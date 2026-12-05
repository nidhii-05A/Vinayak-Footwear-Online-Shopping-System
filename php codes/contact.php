<?php include 'includes/header.php'; ?>

<div class="contact-container">
    <div class="contact-card">
        <div class="contact-header">
            <h2>Contact Us 📞</h2>
            <p>Have questions? We'd love to hear from you!</p>
        </div>
        <div class="contact-body">
            <div class="contact-grid">
                <div class="contact-form-section">
                    <h3>Send us a Message</h3>
                    <form method="POST">
                        <div class="contact-form-group">
                            <label>Your Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                        </div>
                        <div class="contact-form-group">
                            <label>Your Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="contact-form-group">
                            <label>Your Message</label>
                            <textarea name="message" class="form-control" placeholder="How can we help you?" rows="4" required></textarea>
                        </div>
                        <button type="submit" name="send" class="btn-contact">Send Message</button>
                    </form>
                    <?php
                    if (isset($_POST['send'])) {
                        echo "<div class='contact-success'>Thank you for contacting us! We'll get back to you soon. 📧</div>";
                    }
                    ?>
                </div>
                <div class="contact-info-section">
                    <h3>Get in Touch</h3>
                    <div class="contact-info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Email</strong>
                            <p>v</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Phone</strong>
                            <p>+91-9892</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Address</strong>
                            <p>abc</p>
                        </div>
                    </div>
                    <div class="contact-map">
                        <iframe src="" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
