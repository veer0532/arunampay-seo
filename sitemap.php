<?php
header("Content-Type: application/xml; charset=utf-8");
include 'db.php';

$base_url = "https://yourdomain.com/"; // Apna domain name daalein

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

$result = $conn->query("SELECT slug, updated_at FROM seo_pages");
while ($row = $result->fetch_assoc()) {
    $date = date('Y-m-d', strtotime($row['updated_at']));
    echo '<url>';
    echo '<loc>' . htmlspecialchars($base_url . $row['slug']) . '</loc>';
    echo '<lastmod>' . $date . '</lastmod>';
    echo '<changefreq>weekly</changefreq>';
    echo '<priority>0.8</priority>';
    echo '</url>';
}

echo '</urlset>';
?>