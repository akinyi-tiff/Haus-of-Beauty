<?php include 'header.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you. Reach out or visit our salon.</p>
    </div>
</section>

<section class="contact-section">
    <div class="container">

        <div class="contact-grid">

            <!-- Contact Information -->
            <div class="contact-info">

                <h2>Get In Touch</h2>

                <p>
                    Have a question about our services or your appointment?
                    Contact us using the details below or send us a message.
                </p>

                <div class="info-box">
                    <h3>📍 Address</h3>
                    <p>Naivasha Road, Nairobi, Kenya Main Branch</p>
                </div>

                <div class="info-box">
                    <h3>📞 Phone</h3>
                    <p>+254 712 345 678</p>
                </div>

                <div class="info-box">
                    <h3>✉ Email</h3>
                    <p>info@hausofbeauty.co.ke</p>
                </div>

                <div class="info-box">
                    <h3>🕒 Opening Hours</h3>
                    <p>Monday – Saturday</p>
                    <p>8:00 AM – 7:00 PM</p>
                </div>

            </div>

            <!-- Contact Form -->
            <div class="contact-form">

                <h2>Send Us a Message</h2>

                <form action="#" method="POST">

                    <input type="text"
                           name="name"
                           placeholder="Full Name"
                           required>

                    <input type="email"
                           name="email"
                           placeholder="Email Address"
                           required>

                    <input type="text"
                           name="subject"
                           placeholder="Subject"
                           required>

                    <textarea name="message"
                              rows="6"
                              placeholder="Write your message..."
                              required></textarea>

                    <button type="submit" class="btn">
                        Send Message
                    </button>

                </form>

            </div>

        </div>

    </div>
</section>

<?php include 'footer.php'; ?>