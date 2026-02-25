<?php require_once 'check_auth.php'; ?>
<?php
require_once '../includes/db_connect.php';

// Fetch all companies
$sql = "SELECT * FROM companies ORDER BY company_name ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Companies - Admin Panel</title>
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

        .success {
            background: #22543d;
            color: #9ae6b4;
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
            border: 1px solid #276749;
            font-weight: 500;
        }

        .table-container {
            background: #2d3748;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #4a5568;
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

        .count {
            color: #a0aec0;
            font-size: 0.95em;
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

        .table-link {
            color: #d69e2e;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .table-link:hover {
            color: #b7791f;
            text-decoration: underline;
        }

        .empty-state {
            text-align: center;
            color: #a0aec0;
            padding: 60px 20px;
        }

        .empty-state-icon {
            font-size: 3em;
            margin-bottom: 15px;
            opacity: 0.3;
        }

        @media (max-width: 1200px) {
            table {
                font-size: 0.9em;
            }

            th,
            td {
                padding: 12px 15px;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                min-width: 800px;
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
                <a href="analytics.php">Analytics</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="page-header">
            <h1>All Companies</h1>
            <p>Manage your stone mason directory</p>
        </div>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="success">✓ Company deleted successfully!</div>
        <?php endif; ?>

        <div class="table-container">
            <div class="table-header">
                <h2>Companies</h2>
                <p class="count">Total: <?php echo $result->num_rows; ?> companies</p>
            </div>

            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Company Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>City</th>
                            <th>County</th>
                            <th>Date Added</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="company-name"><?php echo htmlspecialchars($row['company_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['city']); ?></td>
                                <td><?php echo htmlspecialchars($row['county']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['date_added'])); ?></td>
                                <td>
                                    <a href="edit_company.php?id=<?php echo $row['id']; ?>" class="table-link">Edit</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">📋</div>
                    <h3 style="color: white; margin-bottom: 10px;">No companies found</h3>
                    <p>Add your first company to get started!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>