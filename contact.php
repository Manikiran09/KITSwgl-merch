<?php
// ============================================
// Campus Mart - Contact Page
// ============================================

$pageTitle = 'Contact Us';
$extraCSS = ['forms.css'];
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container" style="max-width:800px;">
        <div class="section-header">
            <h2 class="section-title">Contact Us</h2>
            <p class="section-subtitle">Have questions? We'd love to hear from you</p>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px;">
            <!-- Contact Info -->
            <div style="background:var(--card-bg);border-radius:var(--radius-lg);padding:30px;box-shadow:var(--shadow-sm);">
                <h3 style="font-size:1.2rem;font-weight:600;margin-bottom:20px;">Get In Touch</h3>

                <div style="display:flex;flex-direction:column;gap:20px;">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:40px;height:40px;background:#eff6ff;border-radius:10px;display:flex;align-items:center;justify-content:center;">📍</div>
                        <div>
                            <p style="font-weight:500;font-size:0.9rem;">Address</p>
                            <p style="color:var(--muted);font-size:0.85rem;">123 College Road, Campus Area</p>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:40px;height:40px;background:#eff6ff;border-radius:10px;display:flex;align-items:center;justify-content:center;">📞</div>
                        <div>
                            <p style="font-weight:500;font-size:0.9rem;">Phone</p>
                            <p style="color:var(--muted);font-size:0.85rem;">+91 98765 43210</p>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:40px;height:40px;background:#eff6ff;border-radius:10px;display:flex;align-items:center;justify-content:center;">✉️</div>
                        <div>
                            <p style="font-weight:500;font-size:0.9rem;">Email</p>
                            <p style="color:var(--muted);font-size:0.85rem;">info@campusmart.com</p>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:40px;height:40px;background:#eff6ff;border-radius:10px;display:flex;align-items:center;justify-content:center;">🕐</div>
                        <div>
                            <p style="font-weight:500;font-size:0.9rem;">Working Hours</p>
                            <p style="color:var(--muted);font-size:0.85rem;">Mon - Sat: 9:00 AM - 6:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div style="background:var(--card-bg);border-radius:var(--radius-lg);padding:30px;box-shadow:var(--shadow-sm);">
                <h3 style="font-size:1.2rem;font-weight:600;margin-bottom:20px;">Send a Message</h3>
                <form action="#" method="POST">
                    <div class="form-group">
                        <label for="contact_name">Your Name</label>
                        <input type="text" id="contact_name" name="name" class="form-control" placeholder="Enter your name" required>
                    </div>
                    <div class="form-group">
                        <label for="contact_email">Email</label>
                        <input type="email" id="contact_email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label for="contact_message">Message</label>
                        <textarea id="contact_message" name="message" class="form-control" placeholder="Write your message..." rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
    @media (max-width: 768px) {
        .container > div[style*="grid-template-columns"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
