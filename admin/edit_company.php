<?php require_once 'check_auth.php'; ?>
<?php
require_once '../includes/db_connect.php';

$company_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle delete
if (isset($_POST['delete'])) {
    $sql = "DELETE FROM companies WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $company_id);

    if ($stmt->execute()) {
        header('Location: list_companies.php?deleted=1');
        exit;
    }
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['delete'])) {
    $company_name = $_POST['company_name'];
    $contact_name = $_POST['contact_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $website = $_POST['website'];
    $address_line1 = $_POST['address_line1'];
    $address_line2 = $_POST['address_line2'];
    $city = $_POST['city'];
    $county = $_POST['county'];
    $postcode = $_POST['postcode'];
    $description = $_POST['description'];
    $postcode_areas = $_POST['postcode_areas'];

    // Update company
    $sql = "UPDATE companies SET 
            company_name = ?, contact_name = ?, phone = ?, email = ?, 
            website = ?, address_line1 = ?, address_line2 = ?, city = ?, 
            county = ?, postcode = ?, description = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssssssi",
        $company_name,
        $contact_name,
        $phone,
        $email,
        $website,
        $address_line1,
        $address_line2,
        $city,
        $county,
        $postcode,
        $description,
        $company_id
    );

    if ($stmt->execute()) {
        // Delete old postcode areas
        $sql_delete = "DELETE FROM coverage_postcodes WHERE company_id = ?";
        $stmt_delete = $conn->prepare($sql_delete);
        $stmt_delete->bind_param("i", $company_id);
        $stmt_delete->execute();

        // Insert new postcode areas
        if (!empty($postcode_areas)) {
            $areas = array_map('trim', explode(',', $postcode_areas));
            $sql_area = "INSERT INTO coverage_postcodes (company_id, postcode_area) VALUES (?, ?)";
            $stmt_area = $conn->prepare($sql_area);

            foreach ($areas as $area) {
                if (!empty($area)) {
                    $stmt_area->bind_param("is", $company_id, $area);
                    $stmt_area->execute();
                }
            }
        }

        $success = "✓ Company updated successfully!";
    } else {
        $error = "Error: " . $stmt->error;
    }
}

// Fetch company data
$sql = "SELECT * FROM companies WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $company_id);
$stmt->execute();
$result = $stmt->get_result();
$company = $result->fetch_assoc();

if (!$company) {
    header('Location: list_companies.php');
    exit;
}

// Fetch coverage areas
$sql_areas = "SELECT postcode_area FROM coverage_postcodes WHERE company_id = ? ORDER BY postcode_area";
$stmt_areas = $conn->prepare($sql_areas);
$stmt_areas->bind_param("i", $company_id);
$stmt_areas->execute();
$result_areas = $stmt_areas->get_result();

$coverage_areas = [];
while ($row = $result_areas->fetch_assoc()) {
    $coverage_areas[] = $row['postcode_area'];
}
$coverage_areas_str = implode(', ', $coverage_areas);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Company - Admin Panel</title>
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
            max-width: 1200px;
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
            max-width: 900px;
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

        .error {
            background: #742a2a;
            color: #feb2b2;
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
            border: 1px solid #9b2c2c;
            font-weight: 500;
        }

        .form-container {
            background: #2d3748;
            padding: 35px;
            border-radius: 12px;
            border: 1px solid #4a5568;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
            font-weight: 600;
            color: #e2e8f0;
            font-size: 0.95em;
        }

        label:first-of-type {
            margin-top: 0;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px 16px;
            background: #1a202c;
            border: 2px solid #4a5568;
            border-radius: 8px;
            color: white;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            outline: none;
            border-color: #d69e2e;
            background: #1a1f2e;
            box-shadow: 0 0 0 3px rgba(214, 158, 46, 0.1);
        }

        input::placeholder,
        textarea::placeholder {
            color: #718096;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .help-text {
            font-size: 0.85em;
            color: #a0aec0;
            margin-top: 6px;
            display: block;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        button,
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #d69e2e;
            color: white;
        }

        .btn-primary:hover {
            background: #b7791f;
            transform: translateY(-1px);
        }

        .btn-danger {
            background: #c53030;
            color: white;
        }

        .btn-danger:hover {
            background: #9b2c2c;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #4a5568;
            color: white;
        }

        .btn-secondary:hover {
            background: #2d3748;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }

            .form-container {
                padding: 25px 20px;
            }

            .button-group {
                flex-direction: column;
            }

            button,
            .btn {
                width: 100%;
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
            <h1>Edit Company</h1>
            <p>Update company information</p>
        </div>

        <?php if (isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" onsubmit="return confirmAction(event);">
                <label>Company Name *</label>
                <input type="text" name="company_name" value="<?php echo htmlspecialchars($company['company_name']); ?>" required>

                <label>Contact Name</label>
                <input type="text" name="contact_name" value="<?php echo htmlspecialchars($company['contact_name']); ?>">

                <label>Phone *</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($company['phone']); ?>" required>

                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($company['email']); ?>">

                <label>Website</label>
                <input type="text" name="website" value="<?php echo htmlspecialchars($company['website']); ?>" placeholder="https://">

                <label>Address Line 1</label>
                <input type="text" name="address_line1" value="<?php echo htmlspecialchars($company['address_line1']); ?>">

                <label>Address Line 2</label>
                <input type="text" name="address_line2" value="<?php echo htmlspecialchars($company['address_line2']); ?>">

                <label>City</label>
                <input type="text" name="city" value="<?php echo htmlspecialchars($company['city']); ?>">

                <label>County</label>
                <input type="text" name="county" value="<?php echo htmlspecialchars($company['county']); ?>">

                <label>Postcode</label>
                <input type="text" name="postcode" value="<?php echo htmlspecialchars($company['postcode']); ?>">

                <label>Coverage Areas (Postcode Areas) *</label>
                <input type="text" name="postcode_areas" value="<?php echo htmlspecialchars($coverage_areas_str); ?>" required placeholder="e.g., CM1, CM2, EN1, IG1">
                <span class="help-text">Enter postcode areas separated by commas</span>

                <label>Description</label>
                <textarea name="description" placeholder="Brief description of the company..."><?php echo htmlspecialchars($company['description']); ?></textarea>

                <div class="button-group">
                    <button type="submit" class="btn-primary">Save Changes</button>
                    <button type="submit" name="delete" class="btn-danger" onclick="return confirm('Are you sure you want to delete this company? This cannot be undone.');">Delete Company</button>
                    <a href="list_companies.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function confirmAction(event) {
            if (event.submitter && event.submitter.name === 'delete') {
                return confirm('Are you sure you want to delete this company? This cannot be undone.');
            }
            return true;
        }
    </script>
</body>

</html>