<?php
include 'db.php';
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

$stmt = $conn->prepare("SELECT * FROM seo_pages WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();
$page = $result->fetch_assoc();

if (!$page) {
    http_response_code(404);
    echo "Page not found";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page['page_title']); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($page['meta_description']); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page['keywords']); ?>">
</head>
<body style="font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 20px;">
    <h1><?php echo htmlspecialchars($page['heading']); ?></h1>
    <div><?php echo nl2br(htmlspecialchars($page['content'])); ?></div>
</body>
</html>