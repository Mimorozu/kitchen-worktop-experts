<?php
require_once 'includes/db_connect.php';

header('Content-Type: application/xml; charset=utf-8');

// Get all active companies
$sql = "SELECT id, company_name FROM companies WHERE active = 1";
$result = $conn->query($sql);

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
  
  <!-- Homepage -->
  <url>
    <loc>https://kitchenworktopexperts.co.uk/</loc>
    <lastmod><?php echo date('Y-m-d'); ?></lastmod>
    <changefreq>weekly</changefreq>
    <priority>1.0</priority>
  </url>
  
  <!-- Privacy Policy -->
  <url>
    <loc>https://kitchenworktopexperts.co.uk/privacy.php</loc>
    <lastmod><?php echo date('Y-m-d'); ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.3</priority>
  </url>
  
  <!-- Terms of Service -->
  <url>
    <loc>https://kitchenworktopexperts.co.uk/terms.php</loc>
    <lastmod><?php echo date('Y-m-d'); ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.3</priority>
  </url>
  
  <?php
  // Optional: Add individual company pages if you create them in the future
  // Uncomment this when you have individual company detail pages
  /*
  while ($row = $result->fetch_assoc()) {
    $company_slug = strtolower(str_replace(' ', '-', $row['company_name']));
    echo '<url>';
    echo '<loc>https://kitchenworktopexperts.co.uk/company/' . htmlspecialchars($company_slug) . '</loc>';
    echo '<lastmod>' . date('Y-m-d') . '</lastmod>';
    echo '<changefreq>monthly</changefreq>';
    echo '<priority>0.6</priority>';
    echo '</url>';
  }
  */
  ?>
  
</urlset>