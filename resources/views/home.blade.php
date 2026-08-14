<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tahir Boost - SMM Panel</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #172033;
        }

        nav {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            padding: 16px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 8px;
            font-size: 14px;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.18);
        }

        .login {
            border: 1px solid rgba(255,255,255,0.6);
        }

        .register {
            background: white;
            color: #2563eb !important;
            font-weight: bold;
        }

        .hero {
            padding: 80px 20px 70px;
            text-align: center;
            background: linear-gradient(135deg, #eef4ff, #f7f0ff);
        }

        .badge {
            display: inline-block;
            background: #e0e7ff;
            color: #4338ca;
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 46px;
            margin-bottom: 18px;
            line-height: 1.15;
        }

        .hero h1 span {
            color: #2563eb;
        }

        .hero p {
            max-width: 650px;
            margin: auto;
            color: #64748b;
            font-size: 18px;
            line-height: 1.7;
        }

        .buttons {
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 13px 25px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            margin: 5px;
        }

        .primary {
            background: #2563eb;
            color: white;
        }

        .secondary {
            background: white;
            color: #2563eb;
            border: 1px solid #dbe3f0;
        }

        .section {
            padding: 60px 7%;
            text-align: center;
        }

        .section h2 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .section-subtitle {
            color: #64748b;
            margin-bottom: 35px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            max-width: 1100px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 30px 22px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }

        .icon {
            font-size: 35px;
            margin-bottom: 15px;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card p {
            color: #64748b;
            line-height: 1.6;
            font-size: 14px;
        }

        .stats {
            background: #111827;
            color: white;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            text-align: center;
            padding: 45px 7%;
            gap: 20px;
        }

        .stat h3 {
            font-size: 30px;
            margin-bottom: 7px;
        }

        .stat p {
            color: #9ca3af;
        }

        footer {
            background: #0b1120;
            color: #9ca3af;
            text-align: center;
            padding: 25px;
            font-size: 14px;
        }

        @media (max-width: 700px) {
            nav {
                padding: 15px 20px;
            }

            .logo {
                width: 100%;
                text-align: center;
                margin-bottom: 12px;
            }

            .nav-links {
                width: 100%;
                justify-content: center;
            }

            .hero {
                padding: 60px 18px;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero p {
                font-size: 16px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">🚀 Tahir Boost</div>

    <div class="nav-links">
        <a href="/">Home</a>
        <a href="/services">Services</a>
        <a href="/login" class="login">Login</a>
        <a href="/register" class="register">Register</a>
    </div>
</nav>

<section class="hero">
    <div class="badge">⚡ Fast • Reliable • Affordable</div>

    <h1>
        Grow Your Social Media<br>
        <span>With Tahir Boost</span>
    </h1>

    <p>
        Get powerful social media services at affordable prices.
        Choose from a wide range of services and boost your social presence easily.
    </p>

    <div class="buttons">
        <a href="/register" class="btn primary">🚀 Get Started</a>
        <a href="/services" class="btn secondary">View Services</a>
    </div>
</section>

<section class="section">
    <h2>Why Choose Tahir Boost?</h2>
    <p class="section-subtitle">
        Everything you need to grow your social media presence.
    </p>

    <div class="cards">

        <div class="card">
            <div class="icon">⚡</div>
            <h3>Fast Delivery</h3>
            <p>
                Our services are designed for quick and reliable delivery.
            </p>
        </div>

        <div class="card">
            <div class="icon">💰</div>
            <h3>Affordable Prices</h3>
            <p>
                Get high-quality social media services at competitive prices.
            </p>
        </div>

        <div class="card">
            <div class="icon">🔒</div>
            <h3>Secure & Reliable</h3>
            <p>
                Your account and payment information are handled securely.
            </p>
        </div>

    </div>
</section>

<section class="stats">

    <div class="stat">
        <h3>24/7</h3>
        <p>Service Availability</p>
    </div>

    <div class="stat">
        <h3>⚡ Fast</h3>
        <p>Order Processing</p>
    </div>

    <div class="stat">
        <h3>💯</h3>
        <p>Customer Focused</p>
    </div>

</section>

<section class="section">
    <h2>Ready to Get Started?</h2>
    <p class="section-subtitle">
        Create your account and start using Tahir Boost today.
    </p>

    <a href="/register" class="btn primary">Create Account</a>
    <a href="/login" class="btn secondary">Login</a>
</section>

<footer>
    © 2026 Tahir Boost. All Rights Reserved.
</footer>

<a href="https://wa.me/923419594472" target="_blank" class="whatsapp-float">WhatsApp</a><style>.whatsapp-float{position:fixed;right:20px;bottom:20px;width:70px;height:55px;background:#25D366;color:white;border-radius:30px;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:bold;text-decoration:none;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,.25)}</style></body>
</html>

