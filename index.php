<?php
require_once 'includes/db_connect.php';

$results = [];
$search_performed = false;
$postcode_entered = '';

// Handle search
if (isset($_GET['postcode']) && !empty($_GET['postcode'])) {
    $search_performed = true;
    $postcode_entered = strtoupper(trim($_GET['postcode']));
    
    // Extract postcode area (e.g., "CM1 5TG" becomes "CM1", "GL50 2PR" becomes "GL50")
    preg_match('/^([A-Z]{1,2}\d{1,2}[A-Z]?)/', $postcode_entered, $matches);
    
    if (isset($matches[1])) {
        $postcode_area = $matches[1];
        
        // Find companies covering this postcode area
        $sql = "SELECT DISTINCT c.* 
                FROM companies c
                INNER JOIN coverage_postcodes cp ON c.id = cp.company_id
                WHERE cp.postcode_area = ? AND c.active = 1
                ORDER BY c.company_name ASC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $postcode_area);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Stone Masons Near You | Kitchen Worktop Specialists UK | Free Directory</title>
    <meta name="description" content="Find verified stone masons and kitchen worktop specialists across the UK. Free directory connecting you directly with local fabricators for granite, marble and quartz worktops. No middlemen.">
    <meta name="keywords" content="stone masons, kitchen worktops, granite worktops, quartz worktops, marble worktops, stone fabricators, worktop installation, UK stone masons, kitchen worktop specialists">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Kitchen Worktop Experts">
    <meta property="og:title" content="Find Stone Masons Near You | Kitchen Worktop Experts">
    <meta property="og:description" content="Free directory of verified stone masons across the UK. Connect directly with kitchen worktop specialists for granite, marble and quartz.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://kitchenworktopexperts.co.uk">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Find Stone Masons Near You | Kitchen Worktop Experts">
    <meta name="twitter:description" content="Free directory of verified stone masons across the UK.">
    <link rel="canonical" href="https://kitchenworktopexperts.co.uk">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%232d3748'/%3E%3Ctext x='50' y='70' font-size='60' text-anchor='middle' fill='%23d69e2e' font-family='Arial, sans-serif' font-weight='bold'%3EK%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "Kitchen Worktop Experts",
      "url": "https://kitchenworktopexperts.co.uk",
      "description": "Free directory of verified stone masons and kitchen worktop specialists across the UK",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "https://kitchenworktopexperts.co.uk/?postcode={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "Kitchen Worktop Experts",
      "description": "Directory service connecting customers with verified stone mason specialists",
      "url": "https://kitchenworktopexperts.co.uk",
      "areaServed": {
        "@type": "Country",
        "name": "United Kingdom"
      },
      "serviceType": "Stone Mason Directory"
    }
    </script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            line-height: 1.6;
            color: #2d3748;
            background: #f7fafc;
        }
        
        /* Header */
        .header {
            background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
            color: white;
            padding: 80px 20px 100px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                linear-gradient(30deg, #2d3748 12%, transparent 12.5%, transparent 87%, #2d3748 87.5%, #2d3748),
                linear-gradient(150deg, #2d3748 12%, transparent 12.5%, transparent 87%, #2d3748 87.5%, #2d3748),
                linear-gradient(30deg, #2d3748 12%, transparent 12.5%, transparent 87%, #2d3748 87.5%, #2d3748),
                linear-gradient(150deg, #2d3748 12%, transparent 12.5%, transparent 87%, #2d3748 87.5%, #2d3748);
            background-size: 80px 140px;
            background-position: 0 0, 0 0, 40px 70px, 40px 70px;
            opacity: 0.05;
            pointer-events: none;
        }
        
        .logo {
            font-size: 2em;
            font-weight: 700;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
            position: relative;
        }
        
        .logo-accent {
            color: #d69e2e;
        }
        
        .header h1 {
            font-size: 3em;
            font-weight: 700;
            margin-bottom: 15px;
            letter-spacing: -1px;
            position: relative;
        }
        
        .header .subtitle {
            font-size: 1.3em;
            opacity: 0.9;
            font-weight: 300;
            position: relative;
        }
        
        /* Container */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Search Box */
        .search-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            margin-top: -60px;
            position: relative;
            z-index: 10;
        }
        
        .search-form {
            display: flex;
            gap: 12px;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .search-form input[type="text"] {
            flex: 1;
            padding: 18px 24px;
            font-size: 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
        }
        
        .search-form input[type="text"]:focus {
            outline: none;
            border-color: #d69e2e;
            box-shadow: 0 0 0 3px rgba(214, 158, 46, 0.1);
        }
        
        .search-form button {
            padding: 18px 40px;
            background: #d69e2e;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            white-space: nowrap;
        }
        
        .search-form button:hover {
            background: #b7791f;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(214, 158, 46, 0.3);
        }
        
        /* Results */
        .results {
            margin-top: 60px;
            margin-bottom: 60px;
        }
        
        .results-header {
            margin-bottom: 30px;
        }
        
        .results-header h2 {
            color: #2d3748;
            font-size: 2em;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        .results-count {
            color: #718096;
            font-size: 1.1em;
        }
        
        /* Company Cards */
        .company-card {
            background: white;
            padding: 32px;
            margin-bottom: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: all 0.3s;
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
        }
        
        .company-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #d69e2e, #b7791f);
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .company-card:hover::before {
            opacity: 1;
        }
        
        .company-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
            border-color: #d69e2e;
        }
        
        .company-name {
            font-size: 1.6em;
            color: #2d3748;
            margin-bottom: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .verified-badge {
            background: #48bb78;
            color: white;
            font-size: 0.5em;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-show-contact {
            background: #d69e2e;
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            font-family: 'Inter', sans-serif;
        }
        
        .btn-show-contact:hover {
            background: #b7791f;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(214, 158, 46, 0.3);
        }
        
        .btn-show-contact:disabled {
            background: #48bb78;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-show-contact:disabled:hover {
            background: #48bb78;
        }
        
        .company-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px;
            background: #f7fafc;
            border-radius: 8px;
        }
        
        .info-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            margin-top: 2px;
        }
        
        .info-content {
            flex: 1;
        }
        
        .info-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.85em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        
        .info-value {
            color: #2d3748;
            font-size: 1em;
        }
        
        .info-value a {
            color: #d69e2e;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        
        .info-value a:hover {
            color: #b7791f;
            text-decoration: underline;
        }
        
        .description {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
            color: #4a5568;
            line-height: 1.7;
        }
        
        /* No Results */
        .no-results {
            background: white;
            padding: 60px 40px;
            border-radius: 12px;
            text-align: center;
            border: 2px dashed #e2e8f0;
        }
        
        .no-results-icon {
            font-size: 4em;
            margin-bottom: 20px;
            opacity: 0.3;
        }
        
        .no-results h3 {
            color: #2d3748;
            font-size: 1.5em;
            margin-bottom: 12px;
        }
        
        .no-results p {
            color: #718096;
            margin-bottom: 8px;
        }
        
        /* About Section */
        .about {
            background: white;
            padding: 50px;
            border-radius: 12px;
            margin-top: 40px;
            margin-bottom: 60px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        
        .about h2 {
            color: #2d3748;
            margin-bottom: 24px;
            font-size: 2em;
            font-weight: 600;
        }
        
        .about p {
            color: #4a5568;
            line-height: 1.8;
            margin-bottom: 16px;
            font-size: 1.05em;
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .feature {
            text-align: center;
            padding: 30px 20px;
            background: #f7fafc;
            border-radius: 10px;
        }
        
        .feature-icon {
            margin-bottom: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80px;
        }
        
        .feature-icon svg {
            transition: transform 0.3s;
        }
        
        .feature:hover .feature-icon svg {
            transform: scale(1.1);
        }
        
        .feature h3 {
            color: #2d3748;
            margin-bottom: 10px;
            font-size: 1.2em;
        }
        
        .feature p {
            color: #718096;
            font-size: 0.95em;
        }
        
        /* Footer */
        .footer {
            background: #2d3748;
            color: white;
            padding: 40px 20px;
            margin-top: 60px;
        }
        
        .footer-content {
            max-width: 1100px;
            margin: 0 auto;
            text-align: center;
        }
        
        .footer p {
            opacity: 0.8;
            margin-bottom: 8px;
        }
        
        .footer-logo {
            font-size: 1.5em;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2em;
            }
            
            .header .subtitle {
                font-size: 1.1em;
            }
            
            .search-form {
                flex-direction: column;
            }
            
            .search-form button {
                width: 100%;
            }
            
            .company-info {
                grid-template-columns: 1fr;
            }
            
            .search-box {
                padding: 30px 20px;
            }
            
            .about {
                padding: 30px 20px;
            }
            
            .features {
                grid-template-columns: 1fr;
            }
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Kitchen Worktop <span class="logo-accent">Experts</span></div>
        <h1>Find Verified Stone Masons</h1>
        <p class="subtitle">Connect directly with kitchen worktop specialists across the UK - 100% Free</p>
    </div>
    
    <div class="container">
        <div class="search-box">
            <form method="GET" class="search-form">
                <input 
                    type="text" 
                    name="postcode" 
                    placeholder="Enter your postcode (e.g., GL50 2PR)" 
                    value="<?php echo htmlspecialchars($postcode_entered); ?>"
                    required
                >
                <button type="submit">Search</button>
            </form>
        </div>
        
        <?php if ($search_performed): ?>
            <div class="results">
                <div class="results-header">
                    <h2>Stone Masons Near You</h2>
                    <p class="results-count">Found <?php echo count($results); ?> verified specialist<?php echo count($results) != 1 ? 's' : ''; ?> covering <?php echo htmlspecialchars($postcode_entered); ?></p>
                </div>
                
                <?php if (count($results) > 0): ?>
                    <?php foreach ($results as $company): ?>
                        <div class="company-card" itemscope itemtype="https://schema.org/LocalBusiness">
                            <meta itemprop="priceRange" content="$$">
                            
                            <h3 class="company-name" itemprop="name">
                                <?php echo htmlspecialchars($company['company_name']); ?>
                                <span class="verified-badge">Verified</span>
                            </h3>
                            
                            <?php if (!empty($company['description'])): ?>
                                <div class="description" itemprop="description">
                                    <?php echo nl2br(htmlspecialchars($company['description'])); ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Show Contact Details Button -->
                            <button class="btn-show-contact" onclick="showContactDetails(<?php echo $company['id']; ?>, '<?php echo htmlspecialchars($postcode_entered); ?>')" id="btn-<?php echo $company['id']; ?>">
                                <svg style="width: 20px; height: 20px; margin-right: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Show Contact Details
                            </button>
                            
                            <!-- Contact Info (hidden initially) -->
                            <div class="company-info" id="info-<?php echo $company['id']; ?>" style="display: none;">
                                <?php if (!empty($company['phone'])): ?>
                                    <div class="info-item">
                                        <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        <div class="info-content">
                                            <div class="info-label">Phone</div>
                                            <div class="info-value">
                                                <a href="tel:<?php echo htmlspecialchars($company['phone']); ?>">
                                                    <?php echo htmlspecialchars($company['phone']); ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($company['email'])): ?>
                                    <div class="info-item">
                                        <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        <div class="info-content">
                                            <div class="info-label">Email</div>
                                            <div class="info-value">
                                                <a href="mailto:<?php echo htmlspecialchars($company['email']); ?>">
                                                    <?php echo htmlspecialchars($company['email']); ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($company['website'])): ?>
                                    <?php 
                                    $tracking_url = 'track_click.php?company_id=' . $company['id'] . 
                                                    '&redirect=' . urlencode($company['website']) . 
                                                    '&postcode=' . urlencode($postcode_entered);
                                    ?>
                                    <div class="info-item">
                                        <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                        </svg>
                                        <div class="info-content">
                                            <div class="info-label">Website</div>
                                            <div class="info-value">
                                                <a href="<?php echo htmlspecialchars($tracking_url); ?>" target="_blank">
                                                    Visit Website
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($company['city']) || !empty($company['county'])): ?>
                                    <div class="info-item">
                                        <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <div class="info-content">
                                            <div class="info-label">Location</div>
                                            <div class="info-value">
                                                <?php 
                                                $location = [];
                                                if (!empty($company['city'])) $location[] = $company['city'];
                                                if (!empty($company['county'])) $location[] = $company['county'];
                                                echo htmlspecialchars(implode(', ', $location));
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Hidden schema metadata -->
                            <?php if (!empty($company['city']) || !empty($company['county'])): ?>
                                <meta itemprop="addressLocality" content="<?php 
                                    $location = [];
                                    if (!empty($company['city'])) $location[] = $company['city'];
                                    if (!empty($company['county'])) $location[] = $company['county'];
                                    echo htmlspecialchars(implode(', ', $location));
                                ?>">
                            <?php endif; ?>
                            <?php if (!empty($company['phone'])): ?>
                                <meta itemprop="telephone" content="<?php echo htmlspecialchars($company['phone']); ?>">
                            <?php endif; ?>
                            <meta itemprop="areaServed" content="United Kingdom">
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-results">
                        <div class="no-results-icon">🔍</div>
                        <h3>No stone masons found in your area</h3>
                        <p>We couldn't find any verified stone masons covering <?php echo htmlspecialchars($postcode_entered); ?>.</p>
                        <p>Try searching a nearby postcode or check back soon as we're always adding new specialists.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php
            // Get company count for stats
            $count_sql = "SELECT COUNT(*) as total FROM companies WHERE active = 1";
            $count_result = $conn->query($count_sql);
            $company_count = $count_result->fetch_assoc()['total'];
            ?>
            
            <div style="background: white; border-radius: 12px; padding: 40px; margin-top: 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; text-align: center;">
                    <div>
                        <div style="font-size: 3em; font-weight: 700; color: #d69e2e; margin-bottom: 8px;">
                            <?php echo $company_count; ?>+
                        </div>
                        <div style="color: #718096; font-weight: 500;">Verified Stone Masons</div>
                    </div>
                    <div>
                        <div style="font-size: 3em; font-weight: 700; color: #d69e2e; margin-bottom: 8px;">15+</div>
                        <div style="color: #718096; font-weight: 500;">Years Experience</div>
                    </div>
                    <div>
                        <div style="font-size: 3em; font-weight: 700; color: #d69e2e; margin-bottom: 8px;">100%</div>
                        <div style="color: #718096; font-weight: 500;">Free Service</div>
                    </div>
                </div>
            </div>
            
            <div class="about">
                <h2>Welcome to Kitchen Worktop Experts</h2>
                <p>We connect homeowners and builders directly with verified stone mason specialists across the UK who cut and install premium kitchen worktops.</p>
                <p>Our directory features only genuine stone fabricators working with natural granite, marble, and engineered quartz. No middlemen, no markup - just direct access to the craftsmen who'll transform your kitchen.</p>
                
                <div class="features">
                    <div class="feature">
                        <div class="feature-icon">
                            <svg width="60" height="60" fill="none" stroke="#d69e2e" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3>Verified Specialists</h3>
                        <p>Every stone mason in our directory is verified and experienced in kitchen worktop fabrication</p>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">
                            <svg width="60" height="60" fill="none" stroke="#d69e2e" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3>Direct Pricing</h3>
                        <p>Go straight to the source and save money by cutting out the middlemen</p>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">
                            <svg width="60" height="60" fill="none" stroke="#d69e2e" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h3>Local Experts</h3>
                        <p>Find experienced stone masons in your area who understand local requirements</p>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">
                            <svg width="60" height="60" fill="none" stroke="#d69e2e" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                            </svg>
                        </div>
                        <h3>Always Free</h3>
                        <p>Our directory is completely free to use - no registration, no hidden charges</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="footer">
        <div class="footer-content">
            <div class="footer-logo">Kitchen Worktop <span style="color: #d69e2e;">Experts</span></div>
            <p>Connecting you with verified stone mason specialists across the UK</p>
            <p style="margin-top: 15px;">
                <a href="privacy.php" style="color: #d69e2e; text-decoration: none; margin: 0 10px;">Privacy Policy</a> |
                <a href="terms.php" style="color: #d69e2e; text-decoration: none; margin: 0 10px;">Terms of Service</a>
            </p>
            <p style="margin-top: 20px; font-size: 0.9em;">&copy; <?php echo date('Y'); ?> Kitchen Worktop Experts. All rights reserved.</p>
        </div>
    </div>

    <script>
    function showContactDetails(companyId, postcode) {
        const button = document.getElementById('btn-' + companyId);
        const infoDiv = document.getElementById('info-' + companyId);
        
        // Disable button immediately
        button.disabled = true;
        button.innerHTML = '<svg style="width: 20px; height: 20px; margin-right: 8px; animation: spin 1s linear infinite;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>Loading...';
        
        // Track the contact reveal
        fetch('track_contact_reveal.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'company_id=' + companyId + '&postcode=' + encodeURIComponent(postcode)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show the contact info
                infoDiv.style.display = 'grid';
                
                // Update button
                button.innerHTML = '<svg style="width: 20px; height: 20px; margin-right: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>Contact Details Shown';
                
                // Scroll to contact info
                infoDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
                button.innerHTML = 'Error - Please refresh';
                button.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            button.innerHTML = 'Error - Please refresh';
            button.disabled = false;
        });
    }
    </script>
</body>
</html>