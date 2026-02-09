<!DOCTYPE html>
<html>
<head>
    <title>Football SACCO</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f2f6fc;
            font-family: 'Poppins', sans-serif;
        }

        .hero-section {
            height: 100vh;
            background: linear-gradient(135deg, #0d1b2a, #1b263b, #415a77);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 20px;
        }

        .hero-section h1 {
            font-size: 55px;
            font-weight: 800;
        }

        .hero-section p {
            font-size: 20px;
            opacity: 0.9;
        }

        .btn-custom {
            padding: 12px 28px;
            border-radius: 50px;
            margin: 10px;
            font-size: 17px;
        }

        .btn-register { background: #38b000; color: #fff; }
        .btn-login { background: #1e90ff; color: #fff; }
        .btn-admin { background: #ff7b00; color: #fff; }

        .btn-register:hover { background: #2d8a00; }
        .btn-login:hover { background: #0077e6; }
        .btn-admin:hover { background: #cc6100; }

        .features-section {
            padding: 80px 0;
        }

        .feature-card {
            padding: 30px;
            border-radius: 12px;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
        }

        footer {
            background: #0d1b2a;
            color: #eee;
            padding: 25px;
            text-align: center;
        }
    </style>

</head>
<body>

<!-- HERO -->
<div class="hero-section">
    <div>
        <h1>⚽ Welcome to Football SACCO</h1>
        <p>Smart Savings • Easy Loans • Secure Management</p>

        <div class="mt-4">
            <a href="register.php" class="btn btn-custom btn-register">Register</a>
            <a href="login.php" class="btn btn-custom btn-login">Member Login</a>
            <a href="admin_login.php" class="btn btn-custom btn-admin">Admin Login</a>
        </div>
    </div>
</div>

<!-- FEATURES SECTION -->
<section class="features-section">
    <div class="container text-center">

        <h2 class="fw-bold mb-4">Why Join Football SACCO?</h2>
        <p class="text-muted mb-5">A modern SACCO system designed to empower members.</p>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card">
                    <h4>💰 Smart Savings</h4>
                    <p>Record and track monthly contributions with ease.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <h4>📄 Instant Loan Requests</h4>
                    <p>Borrow loans quickly and receive fast approval.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <h4>📊 Detailed Reports</h4>
                    <p>View contributions, loans, and dividends clearly.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    Football SACCO © 2025 — All Rights Reserved.
</footer>

</body>
</html>
