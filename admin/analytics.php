<?php require_once 'check_auth.php'; ?>
<?php
require_once '../includes/db_connect.php';

// Get contact reveals and website clicks per company
$sql = "SELECT c.company_name, c.id,
        SUM(CASE WHEN wc.click_type = 'contact_reveal' THEN 1 ELSE 0 END) as contact_reveals,
        SUM(CASE WHEN wc.click_type = 'website' THEN 1 ELSE 0 END) as website_clicks,
        COUNT(wc.id) as total_clicks,
        MAX(wc.clicked_at) as last_click
        FROM companies c
        LEFT JOIN website_clicks wc ON c.id = wc.company_id
        GROUP BY c.id
        ORDER BY contact_reveals DESC, c.company_name ASC";
$result = $conn->query($sql);

// Get total clicks overall
$sql_total = "SELECT COUNT(*) as total FROM website_clicks";
$total_result = $conn->query($sql_total);
$total_clicks = $total_result->fetch_assoc()['total'];

// Get total contact reveals
$sql_reveals = "SELECT COUNT(*) as total FROM website_clicks WHERE click_type = 'contact_reveal'";
$reveals_result = $conn->query($sql_reveals);
$total_reveals = $reveals_result->fetch_assoc()['total'];

// Get recent clicks
$sql_recent = "SELECT c.company_name, wc.clicked_at, wc.user_postcode, wc.click_type
               FROM website_clicks wc
               JOIN companies c ON wc.company_id = c.id
               ORDER BY wc.clicked_at DESC
               LIMIT 20";
$recent_result = $conn->query($sql_recent);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #1a202c;
            color: #e2e8f0;
            min-height: 100vh;
        }

        .admin-header {
            background: #2d3748;
            border-bottom: 1px solid #4a5568;
            padding: 20px 0;
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .logo {
            font-size: 1.4em;
            font-weight: 700;
            color: white;
        }

        .logo-accent {
            color: #d69e2e;
        }

        .nav {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .nav a {
            color: #a0aec0;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
            transition: all 0.2s;
            font-weight: 500;
            font-size: 0.95em;
        }

        .nav a:hover {
            background: #4a5568;
            color: white;
        }

        .nav a.active {
            background: #d69e2e;
            color: white;
        }

        .logout-btn {
            color: #fc8181 !important;
            border: 1px solid #4a5568;
        }

        .logout-btn:hover {
            background: #742a2a !important;
            border-color: #9b2c2c;
            color: #feb2b2 !important;
        }

        .container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 30px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            color: white;
            font-size: 2em;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .page-header p {
            color: #a0aec0;
            font-size: 1.05em;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: #2d3748;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #4a5568;
        }

        .stat-label {
            color: #a0aec0;
            font-size: 0.9em;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            color: white;
            font-size: 2.5em;
            font-weight: 700;
            color: #d69e2e;
        }

        .table-container {
            background: #2d3748;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #4a5568;
            margin-bottom: 30px;
        }

        .table-header {
            padding: 20px 25px;
            background: #1a202c;
            border-bottom: 1px solid #4a5568;
        }

        .table-header h2 {
            color: white;
            font-size: 1.3em;
            margin-bottom: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 16px 25px;
            text-align: left;
            border-bottom: 1px solid #4a5568;
        }

        th {
            background: #1a202c;
            font-weight: 600;
            color: #e2e8f0;
            text-transform: uppercase;
            font-size: 0.85em;
            letter-spacing: 0.5px;
        }

        td {
            color: #cbd5e0;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover td {
            background: #1a202c;
        }

        .company-name {
            font-weight: 600;
            color: white;
        }

        .click-count {
            background: #d69e2e;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9em;
            display: inline-block;
        }

        .zero-clicks {
            background: #4a5568;
            color: #a0aec0;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 0.9em;
            }

            th,
            td {
                padding: 12px 15px;
            }
        }
    </style>
</head>

<body>
    <div class="admin-header">
        <div class="header-content">
            <div class="logo">
                Kitchen Worktop <span class="logo-accent">Experts</span>
            </div>
            <div class="nav">
                <a href="add_company.php">Add Company</a>
                <a href="list_companies.php">View All</a>
                <a href="analytics.php" class="active">Analytics</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="page-header">
            <h1>Lead Analytics</h1>
            <p>Track which stone masons are getting the most interest</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Contact Reveals</div>
                <div class="stat-value"><?php echo number_format($total_reveals); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Website Clicks</div>
                <div class="stat-value"><?php echo number_format($total_clicks - $total_reveals); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Companies Listed</div>
                <div class="stat-value"><?php echo $result->num_rows; ?></div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>Leads by Company</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Company Name</th>
                        <th>Contact Reveals</th>
                        <th>Website Clicks</th>
                        <th>Total</th>
                        <th>Last Activity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Reset the result pointer
                    $result->data_seek(0);
                    while ($row = $result->fetch_assoc()): 
                    ?>
                        <tr>
                            <td class="company-name"><?php echo htmlspecialchars($row['company_name']); ?></td>
                            <td>
                                <span class="click-count <?php echo $row['contact_reveals'] == 0 ? 'zero-clicks' : ''; ?>">
                                    <?php echo $row['contact_reveals']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="click-count <?php echo $row['website_clicks'] == 0 ? 'zero-clicks' : ''; ?>" style="background: #4299e1;">
                                    <?php echo $row['website_clicks']; ?>
                                </span>
                            </td>
                            <td><?php echo $row['total_clicks']; ?></td>
                            <td><?php echo $row['last_click'] ? date('d/m/Y H:i', strtotime($row['last_click'])) : 'Never'; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>Recent Activity</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Action</th>
                        <th>Postcode Searched</th>
                        <th>When</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recent_result->num_rows > 0): ?>
                        <?php while ($row = $recent_result->fetch_assoc()): ?>
                            <tr>
                                <td class="company-name"><?php echo htmlspecialchars($row['company_name']); ?></td>
                                <td>
                                    <?php if ($row['click_type'] == 'contact_reveal'): ?>
                                        <span style="color: #d69e2e; font-weight: 600;">📞 Contact Reveal</span>
                                    <?php else: ?>
                                        <span style="color: #4299e1;">🌐 Website Click</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['user_postcode']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['clicked_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #a0aec0; padding: 40px;">
                                No activity tracked yet
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>