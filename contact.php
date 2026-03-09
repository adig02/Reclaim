<?php
// setting the custom metadata
$pageTitle = "Reclaim | Contact";
$pageDesc = "Contact Reclaim for questions about lost items, found items, and our lost & found services.";

// include required files

// adding the header
require './templates/header.php';
?>
    <section class="hero-template found-items">
        <div>
            <h2>Get in Touch</h2>
            <i class="fa-solid fa-paper-plane fa-2x"></i>
        </div>
        <p>Have questions about lost items or our services? We're here to help. Reach out to our team and we'll respond as quickly as possible.</p>
    </section>
    <section class="contact-container">
        <div class="contact-form contact-card">
            <!-- this shows a success message when contact form submitted -->
            <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
                <p class='alert alert-success'>Message Sent Successfully!</p><?php endif; ?>
            <h3>Send us a message</h3>
            <p>Fill out the form below and we'll get back to you within 24 hours.</p>
            <form action="contact.php" method="post">
                <label for="name">Full Name *</label>
                <input id="name" name="name" type="text" required placeholder="Your name">
                <label for="email">Email Address *</label>
                <input id="email" name="email" type="email" required placeholder="you@example.com">
                <label for="subject">Subject *</label>
                <input id="subject" name="subject" type="text" required
                       placeholder="e.g., Question about a found phone">
                <label for="message">Message *</label>
                <textarea id="message" name="message" rows="5" required placeholder="How can we help?"></textarea>
                <div class="form-actions">
                    <button type="submit" class="btn">Send Message</button>
                </div>
            </form>
        </div>
        <div class="contact-card contact-info">
            <h3>Contact Information</h3>
            <div>
                <p class="bold">Address</p>
                <p>301 College Park Avenue</p>
                <p>Barrie, ON L4M 0A1</p>
                <p>Canada</p>
            </div>
            <div>
                <p class="bold">Business Hours</p>
                <p>Monday - Friday: 8:00 AM - 6:00 PM</p>
                <p>Saturday: 9:00 AM - 4:00 PM</p>
                <p>Sunday: Closed</p>
            </div>
            <div>
                <p class="bold">Email</p>
                <p><a href="mailto:support@reclaim.com">support@reclaim.com</a></p>
            </div>
            <div>
                <p class="bold">Phone</p>
                <p><a href="tel:+15551234567">+1 (555) 123-4567</a></p>
            </div>
        </div>
    </section>
    <section class="faq">
        <h3>Frequently Asked Questions</h3>
        <details class="faq-item">
            <summary>How long are items held?</summary>
            <p>Most items are held for up to 60 days. Government-issued IDs may follow different policies.</p>
        </details>
        <details class="faq-item">
            <summary>What proof of ownership do you accept?</summary>
            <p>Non-sensitive details: serial/IMEI, identifying marks, case color/brand, or a purchase photo/receipt snippet.</p>
        </details>
        <details class="faq-item">
            <summary>Can I report a lost item online?</summary>
            <p>Yes! You can report lost items through our website 24/7 using the Report Lost page. Provide a detailed description, and our staff will review your report against recently found items. If we find a match, we'll contact you using the details you provide.</p>
        </details>
        <details class="faq-item">
            <summary>Is my contact information public?</summary>
            <p>No. Your details are used solely for matching and are not displayed publicly.</p>
        </details>
    </section>
<?php
// adding the footer
require './templates/footer.php';
?>