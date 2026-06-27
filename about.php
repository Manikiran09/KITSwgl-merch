<?php
// ============================================
// Campus Mart - About Page
// ============================================

$pageTitle = 'About Us';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container" style="max-width:800px;">
        <div class="section-header">
            <h2 class="section-title">About Campus Mart</h2>
            <p class="section-subtitle">Your one-stop shop for college essentials</p>
        </div>

        <div style="background:var(--card-bg);border-radius:var(--radius-lg);padding:40px;box-shadow:var(--shadow-sm);">
            <p style="font-size:1.05rem;line-height:1.8;color:var(--muted);margin-bottom:24px;">
                Campus Mart was created with a simple mission — to make college life easier for students by providing all essential products in one convenient place. From hoodies and t-shirts to calculators and notebooks, we've got everything you need.
            </p>

            <h3 style="font-size:1.2rem;font-weight:600;margin-bottom:12px;">Our Mission</h3>
            <p style="font-size:0.95rem;line-height:1.8;color:var(--muted);margin-bottom:24px;">
                To provide high-quality, affordable products designed specifically for college students. We believe that every student deserves access to the tools and gear they need to succeed — without breaking the bank.
            </p>

            <h3 style="font-size:1.2rem;font-weight:600;margin-bottom:12px;">What We Offer</h3>
            <ul style="color:var(--muted);line-height:2;padding-left:20px;margin-bottom:24px;">
                <li>✓ Premium quality hoodies and department t-shirts</li>
                <li>✓ Essential stationery and notebooks</li>
                <li>✓ Tech accessories — pendrives, laptop sleeves, calculators</li>
                <li>✓ Backpacks, water bottles, and ID card holders</li>
                <li>✓ Fast campus delivery</li>
                <li>✓ Student-friendly prices</li>
            </ul>

            <h3 style="font-size:1.2rem;font-weight:600;margin-bottom:12px;">Our Team</h3>
            <p style="font-size:0.95rem;line-height:1.8;color:var(--muted);">
                Campus Mart is a project built by students, for students. We understand what campus life demands, and we're here to make it better — one product at a time.
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
