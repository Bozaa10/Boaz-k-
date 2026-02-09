<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$user = $_SESSION['user'];
$role = $user['role']; // 'admin' or 'member'
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Football SACCO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #eef2f7;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            overflow-x: hidden;
        }

        /* FULL SCREEN LAYOUT */
        .wrapper {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: #0d1b2a;
            color: #fff;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .sidebar h2 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 25px;
            text-align: center;
            letter-spacing: 1px;
        }

        .sidebar a {
            color: #dcdcdc;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 6px;
            display: block;
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #1b263b;
            color: #fff;
        }

        /* TOP NAVBAR */
        .topnav {
            width: 100%;
            background: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .topnav h4 {
            margin: 0;
            font-weight: 600;
        }

        /* MAIN CONTENT */
        .main {
            flex: 1;
            overflow-y: auto;
        }

        /* DASHBOARD CARDS */
        .card-box {
            border: none;
            padding: 25px;
            color: white;
            border-radius: 15px;
            height: 160px;
        }

        .bg1 { background: linear-gradient(135deg, #007bff, #00d4ff); }
        .bg2 { background: linear-gradient(135deg, #28a745, #85ffbd); }
        .bg3 { background: linear-gradient(135deg, #6f42c1, #c77dff); }
        .bg4 { background: linear-gradient(135deg, #ff7b00, #ffbb55); }

        /* Make grid responsive */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="wrapper">

    <!-- =============== SIDEBAR =============== -->
    <div class="sidebar">
        <h2>⚽ Football SACCO</h2>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="profile.php">👤 My Profile</a>

        <?php if ($role == "member"): ?>
            <a href="contributions.php">💰 My Contributions</a>
            <a href="loans.php">📄 My Loans</a>
        <?php endif; ?>

        <?php if ($role == "admin"): ?>
            <a href="manage_members.php">👥 Manage Members</a>
            <a href="manage_loans.php">📊 Loans Control</a>
            <a href="dividends.php">💵 Dividends</a>
            <a href="reports.php">📑 System Reports</a>
        <?php endif; ?>
    </div>

    <!-- =============== MAIN CONTENT =============== -->
    <div class="main">

        <!-- TOP NAV -->
        <div class="topnav">
            <h4>Welcome, <?php echo $user['name']; ?></h4>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>

        <!-- DASHBOARD BODY -->
        <div class="container py-4">

            <h2 class="fw-bold">Dashboard Overview</h2>
            <p class="text-muted">Full-screen adaptable layout</p>

            <!-- DASHBOARD GRID -->
            <div class="dashboard-grid">

                <?php if ($role == "member"): ?>
                    <div class="card-box bg1">
                        <h4>Your Savings</h4>
                        <h2>Ksh <?php echo number_format($user['savings']); ?></h2>
                    </div>

                    <div class="card-box bg2">
                        <h4>Your Loan Balance</h4>
                        <h2>Ksh <?php echo number_format($user['loan_borrowed']); ?></h2>
                    </div>

                    <div class="card-box bg3">
                        <h4>Next Contribution</h4>
                        <h2>Ksh 1,000</h2>
                    </div>

                    <div class="card-box bg4">
                        <h4>Loan Limit</h4>
                        <h2>Ksh 50,000</h2>
                    </div>


                <?php else: ?>  <!-- ADMIN DASH -->

                    <div class="card-box bg1">
                        <h4>Total Members</h4>
                        <h2>56</h2>
                    </div>

                    <div class="card-box bg2">
                        <h4>Total Savings</h4>
                        <h2>Ksh 345,000</h2>
                    </div>

                    <div class="card-box bg3">
                        <h4>Active Loans</h4>
                        <h2>12</h2>
                    </div>

                    <div class="card-box bg4">
                        <h4>Pending Approvals</h4>
                        <h2>3</h2>
                    </div>

                <?php endif; ?>

            </div>
        </div>

    </div>

</div>

</body>
</html>
