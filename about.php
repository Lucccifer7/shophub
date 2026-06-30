<?php
// about.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About — ShopHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>

        /* ── Root Variables ── */
        :root {
            --blue:    #0d6efd;
            --dark:    #0a0f1e;
            --card-bg: #ffffff;
            --text:    #1a1a2e;
            --muted:   #6c757d;
        }

        body { font-family: 'DM Sans', sans-serif; background: #f4f6fb; color: var(--text); }

        /* ── Hero ── */
        .about-hero {
            background: linear-gradient(135deg, #0a0f1e 0%, #0d1b3e 50%, #0a2463 100%);
            padding: 90px 0 70px;
            position: relative;
            overflow: hidden;
        }
        .about-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 80% 50%, rgba(13,110,253,0.18) 0%, transparent 70%),
                radial-gradient(ellipse 40% 60% at 10% 80%, rgba(99,102,241,0.12) 0%, transparent 70%);
        }
        .about-hero::after {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 350px; height: 350px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.05);
            box-shadow: 0 0 0 60px rgba(255,255,255,0.02), 0 0 0 120px rgba(255,255,255,0.01);
        }
        .hero-badge {
            display: inline-block;
            background: rgba(13,110,253,0.2);
            border: 1px solid rgba(13,110,253,0.4);
            color: #7ab3ff;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 6px 18px;
            border-radius: 50px;
            margin-bottom: 20px;
        }
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 900;
            color: #fff;
            line-height: 1.15;
            margin-bottom: 16px;
        }
        .hero-title span { color: #4d9fff; }
        .hero-sub {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.65);
            max-width: 520px;
            line-height: 1.7;
        }

        /* ── Section Titles ── */
        .section-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--blue);
            margin-bottom: 8px;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            font-weight: 700;
            color: var(--text);
            margin-bottom: 0;
        }

        /* ── Developer Card ── */
        .dev-card {
            background: #fff;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 4px 40px rgba(13,110,253,0.08);
            border: 1px solid rgba(13,110,253,0.08);
            position: relative;
            overflow: hidden;
        }
        .dev-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0d6efd, #6366f1, #0d6efd);
            background-size: 200%;
            animation: shimmer 2.5s infinite;
        }
        @keyframes shimmer { 0%,100%{background-position:0%} 50%{background-position:100%} }

        .dev-avatar {
            width: 90px; height: 90px;
            background: linear-gradient(135deg, #0d6efd, #6366f1);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 900;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 8px 24px rgba(13,110,253,0.35);
        }
        .dev-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 4px;
        }
        .dev-role {
            color: var(--blue);
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .info-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f0f4ff;
            border: 1px solid #d4e0ff;
            border-radius: 50px;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
            color: #1a3a7a;
            white-space: nowrap;
        }
        .info-chip i { color: var(--blue); font-size: 13px; }

        /* ── Project Info Card ── */
        .project-card {
            background: #fff;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 4px 40px rgba(0,0,0,0.06);
            border: 1px solid rgba(0,0,0,0.06);
            height: 100%;
        }
        .project-detail-row {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .project-detail-row:last-child { border-bottom: none; padding-bottom: 0; }
        .detail-icon {
            width: 40px; height: 40px;
            background: #f0f4ff;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: var(--blue);
            font-size: 15px;
        }
        .detail-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 2px;
        }
        .detail-value {
            font-size: 15px;
            font-weight: 600;
            color: var(--text);
        }

        /* ── Feature Cards ── */
        .features-section { background: #fff; padding: 80px 0; }
        .feature-card {
            border-radius: 20px;
            padding: 32px 28px;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: default;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.12) !important;
        }
        .feature-card::after {
            content: '';
            position: absolute;
            bottom: -40px; right: -40px;
            width: 120px; height: 120px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
        }
        .feature-num {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 900;
            opacity: 0.15;
            position: absolute;
            top: 16px; right: 24px;
            line-height: 1;
            color: #fff;
        }
        .feature-icon-wrap {
            width: 52px; height: 52px;
            background: rgba(255,255,255,0.2);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            color: #fff;
            margin-bottom: 18px;
        }
        .feature-card h5 {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 10px;
        }
        .feature-card p {
            font-size: 14px;
            color: rgba(255,255,255,0.82);
            line-height: 1.7;
            margin: 0;
        }

        /* Feature card colors */
        .fc-1 { background: linear-gradient(135deg, #0d6efd, #0a58ca); box-shadow: 0 8px 30px rgba(13,110,253,0.25); }
        .fc-2 { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 8px 30px rgba(16,185,129,0.25); }
        .fc-3 { background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 8px 30px rgba(245,158,11,0.25); }
        .fc-4 { background: linear-gradient(135deg, #6366f1, #4f46e5); box-shadow: 0 8px 30px rgba(99,102,241,0.25); }
        .fc-5 { background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 8px 30px rgba(239,68,68,0.25); }

        /* ── Tech Stack ── */
        .tech-section { background: #f4f6fb; padding: 70px 0; }
        .tech-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 50px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            transition: all 0.2s;
        }
        .tech-pill:hover {
            border-color: var(--blue);
            box-shadow: 0 4px 20px rgba(13,110,253,0.12);
            transform: translateY(-2px);
        }
        .tech-pill i { font-size: 16px; }

        /* ── Fade in animation ── */
        .fade-up {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .fade-up.visible { opacity: 1; transform: translateY(0); }
        .delay-1 { transition-delay: 0.1s; }
        .delay-2 { transition-delay: 0.2s; }
        .delay-3 { transition-delay: 0.3s; }
        .delay-4 { transition-delay: 0.4s; }
        .delay-5 { transition-delay: 0.5s; }
    </style>
</head>
<body>

<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/navbar.php'; ?>

<!-- ── HERO ── -->
<section class="about-hero">
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge">BCA Field Project — 2024-25</div>
                <h1 class="hero-title">About <span>ShopHub</span></h1>
                <p class="hero-sub">A fully functional multi-vendor e-commerce marketplace built with PHP, MySQL, and Bootstrap — empowering sellers, customers, and admins on one unified platform.</p>
                <div class="d-flex gap-3 flex-wrap mt-4">
                    <a href="/marketplace/products.php" class="btn btn-primary px-4 py-2">
                        <i class="fas fa-shopping-bag me-2"></i>Explore Products
                    </a>
                    <a href="/marketplace/auth/register.php?role=seller" class="btn btn-outline-light px-4 py-2">
                        <i class="fas fa-store me-2"></i>Become a Seller
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-end">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;max-width:300px">
                    <?php
                    $stats = [
                        ['fas fa-box','31','PHP Files'],
                        ['fas fa-database','7','DB Tables'],
                        ['fas fa-users','3','User Roles'],
                        ['fas fa-star','5','Key Features'],
                    ];
                    foreach ($stats as $s): ?>
                    <div style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);border-radius:16px;padding:20px;text-align:center">
                        <i class="<?= $s[0] ?>" style="color:#4d9fff;font-size:1.4rem;margin-bottom:8px;display:block"></i>
                        <div style="font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:900;color:#fff;line-height:1"><?= $s[1] ?></div>
                        <div style="font-size:12px;color:rgba(255,255,255,0.5);margin-top:4px"><?= $s[2] ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── DEVELOPER + PROJECT INFO ── -->
<section class="py-5" style="background:#f4f6fb">
    <div class="container py-3">
        <div class="row g-4">

            <!-- Developer Card -->
            <div class="col-lg-5 fade-up">
                <div class="dev-card h-100">
                    <p class="section-eyebrow">Meet the Developer</p>
                    <div class="d-flex align-items-center gap-4 mb-4">
                        <div class="dev-avatar">VY</div>
                        <div>
                            <div class="dev-name">Vishal Yadav</div>
                            <div class="dev-role">Full Stack Web Developer</div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="info-chip"><i class="fas fa-id-badge"></i> 22307595122</span>
                        <span class="info-chip"><i class="fas fa-graduation-cap"></i> BCA</span>
                        <span class="info-chip"><i class="fas fa-code"></i> DE1124</span>
                    </div>
                    <hr style="border-color:#f0f0f0">
                    <p style="color:var(--muted);font-size:14px;line-height:1.8;margin:0">
                        An aspiring web developer passionate about building real-world applications. This project was developed as a BCA 5th Semester Field Project to demonstrate full-stack development skills using PHP, MySQL, Bootstrap, and JavaScript.
                    </p>
                    <div class="mt-4 d-flex flex-wrap gap-3">
                        <div style="text-align:center">
                            <div style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:var(--blue)">PHP</div>
                            <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:1px">Backend</div>
                        </div>
                        <div style="width:1px;background:#f0f0f0"></div>
                        <div style="text-align:center">
                            <div style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:#10b981">MySQL</div>
                            <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:1px">Database</div>
                        </div>
                        <div style="width:1px;background:#f0f0f0"></div>
                        <div style="text-align:center">
                            <div style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:#6366f1">Bootstrap</div>
                            <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:1px">Frontend</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project Info Card -->
            <div class="col-lg-7 fade-up delay-1">
                <div class="project-card">
                    <p class="section-eyebrow">Project Information</p>
                    <h2 class="section-title mb-4">ShopHub — Multi-Vendor E-Commerce Marketplace</h2>

                    <div class="project-detail-row">
                        <div class="detail-icon"><i class="fas fa-project-diagram"></i></div>
                        <div>
                            <div class="detail-label">Project Title</div>
                            <div class="detail-value">Multi-Vendor E-Commerce Marketplace</div>
                        </div>
                    </div>
                    <div class="project-detail-row">
                        <div class="detail-icon"><i class="fas fa-user-graduate"></i></div>
                        <div>
                            <div class="detail-label">Developed By</div>
                            <div class="detail-value">Vishal Yadav</div>
                        </div>
                    </div>
                    <div class="project-detail-row">
                        <div class="detail-icon"><i class="fas fa-id-card"></i></div>
                        <div>
                            <div class="detail-label">Registration Number</div>
                            <div class="detail-value">22307595122</div>
                        </div>
                    </div>
                    <div class="project-detail-row">
                        <div class="detail-icon"><i class="fas fa-graduation-cap"></i></div>
                        <div>
                            <div class="detail-label">Program Name</div>
                            <div class="detail-value">Bachelor of Computer Applications (BCA)</div>
                        </div>
                    </div>
                    <div class="project-detail-row">
                        <div class="detail-icon"><i class="fas fa-hashtag"></i></div>
                        <div>
                            <div class="detail-label">Program Code</div>
                            <div class="detail-value">DE1124</div>
                        </div>
                    </div>
                    <div class="project-detail-row">
                        <div class="detail-icon"><i class="fas fa-layer-group"></i></div>
                        <div>
                            <div class="detail-label">Semester</div>
                            <div class="detail-value">5th Semester — Field Project</div>
                        </div>
                    </div>
                    <div class="project-detail-row">
                        <div class="detail-icon"><i class="fas fa-code-branch"></i></div>
                        <div>
                            <div class="detail-label">Tech Stack</div>
                            <div class="detail-value">PHP 8 · MySQL · Bootstrap 5 · JavaScript · AJAX</div>
                        </div>
                    </div>
                    <div class="project-detail-row">
                        <div class="detail-icon"><i class="fas fa-calendar-alt"></i></div>
                        <div>
                            <div class="detail-label">Academic Year</div>
                            <div class="detail-value">2024 – 2025</div>
                        </div>
                    </div>

                    <div class="mt-4 p-3 rounded-3" style="background:#f8f9ff;border:1px solid #e4e9ff">
                        <div class="detail-label mb-1">About This Project</div>
                        <p style="font-size:14px;color:var(--muted);line-height:1.8;margin:0">
                            ShopHub is a web-based multi-vendor marketplace where multiple sellers can register, list products, and sell to customers — all managed by a central admin. It simulates real-world platforms like Amazon and Flipkart, featuring role-based dashboards for Admin, Seller, and Customer with complete CRUD operations, secure authentication, AJAX cart, and responsive design.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ── 5 KEY FEATURES ── -->
<section class="features-section">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <p class="section-eyebrow">What Makes It Special</p>
            <h2 class="section-title">5 Key Features of ShopHub</h2>
        </div>
        <div class="row g-4">

            <!-- Feature 1 -->
            <div class="col-md-6 col-lg-4 fade-up delay-1">
                <div class="feature-card fc-1">
                    <div class="feature-num">01</div>
                    <div class="feature-icon-wrap"><i class="fas fa-users-cog"></i></div>
                    <h5>Role-Based Access Control</h5>
                    <p>Three separate dashboards for Admin, Seller, and Customer. Each role has specific permissions — sellers manage products, customers shop, and admins oversee everything. Fully protected with PHP sessions and bcrypt password hashing.</p>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="col-md-6 col-lg-4 fade-up delay-2">
                <div class="feature-card fc-2">
                    <div class="feature-num">02</div>
                    <div class="feature-icon-wrap"><i class="fas fa-store"></i></div>
                    <h5>Multi-Vendor Product Management</h5>
                    <p>Multiple sellers can register independently and manage their own product listings with image upload, stock tracking, pricing, and category assignment — all from a dedicated seller dashboard without interfering with other sellers.</p>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="col-md-6 col-lg-4 fade-up delay-3">
                <div class="feature-card fc-3">
                    <div class="feature-num">03</div>
                    <div class="feature-icon-wrap"><i class="fas fa-shopping-cart"></i></div>
                    <h5>Smart Cart & Checkout System</h5>
                    <p>Customers can add products from multiple sellers into a single cart. The AJAX-powered cart updates in real-time without page reload. Checkout supports Cash on Delivery, UPI, and Card payments with full order tracking.</p>
                </div>
            </div>

            <!-- Feature 4 -->
            <div class="col-md-6 col-lg-4 fade-up delay-4">
                <div class="feature-card fc-4">
                    <div class="feature-num">04</div>
                    <div class="feature-icon-wrap"><i class="fas fa-search"></i></div>
                    <h5>Advanced Search & Filter</h5>
                    <p>Customers can search products by keyword, filter by category and price range, and sort by newest or price (low to high / high to low). Results update dynamically using PHP-generated SQL queries for fast, accurate discovery.</p>
                </div>
            </div>

            <!-- Feature 5 -->
            <div class="col-md-6 col-lg-4 fade-up delay-5">
                <div class="feature-card fc-5">
                    <div class="feature-num">05</div>
                    <div class="feature-icon-wrap"><i class="fas fa-tachometer-alt"></i></div>
                    <h5>Powerful Admin Panel</h5>
                    <p>A complete admin dashboard to manage the entire platform — block/unblock users and sellers, hide or delete products, update order statuses, and manage product categories. Full visibility into platform statistics and revenue.</p>
                </div>
            </div>

            <!-- Bonus CTA card -->
            <div class="col-md-6 col-lg-4 fade-up delay-5">
                <div class="feature-card" style="background:linear-gradient(135deg,#0a0f1e,#0d1b3e);box-shadow:0 8px 30px rgba(0,0,0,0.2);display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;padding:40px 28px">
                    <i class="fas fa-star" style="font-size:2rem;color:#fbbf24;margin-bottom:16px"></i>
                    <h5 style="font-family:'Playfair Display',serif;color:#fff;font-size:1.15rem;margin-bottom:12px">Ready to Explore?</h5>
                    <p style="color:rgba(255,255,255,0.6);font-size:14px;margin-bottom:20px">Start shopping or register as a seller and list your products today!</p>
                    <a href="/marketplace/products.php" class="btn btn-primary btn-sm px-4">
                        <i class="fas fa-arrow-right me-2"></i>Get Started
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ── TECH STACK ── -->
<section class="tech-section">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <p class="section-eyebrow">Under the Hood</p>
            <h2 class="section-title">Technology Stack</h2>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-3 fade-up delay-1">
            <span class="tech-pill"><i class="fab fa-php" style="color:#7a86b8"></i> PHP 8</span>
            <span class="tech-pill"><i class="fas fa-database" style="color:#f29111"></i> MySQL 8</span>
            <span class="tech-pill"><i class="fab fa-html5" style="color:#e34f26"></i> HTML5</span>
            <span class="tech-pill"><i class="fab fa-css3-alt" style="color:#264de4"></i> CSS3</span>
            <span class="tech-pill"><i class="fab fa-bootstrap" style="color:#7952b3"></i> Bootstrap 5</span>
            <span class="tech-pill"><i class="fab fa-js-square" style="color:#f7df1e"></i> JavaScript</span>
            <span class="tech-pill"><i class="fas fa-bolt" style="color:#0d6efd"></i> AJAX</span>
            <span class="tech-pill"><i class="fas fa-server" style="color:#fb7a24"></i> XAMPP</span>
        </div>
    </div>
</section>

<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/footer.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
    // Scroll fade-in
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.12 });
    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
</script>
</body>
</html>
