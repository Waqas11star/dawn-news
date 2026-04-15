<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dawn News Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <?php 
    // Header ko shamil karna
    include 'header.php'; 
    ?>

    <div class="container mt-5" style="min-height: 400px;">
        <h1>Latest News Articles</h1>
        <p class="lead">Welcome to the central news portal. This content is unique to index.php, but the header and footer are shared across the entire site.</p>
        
        <div class="alert alert-info">
            <strong>DRY Rule:</strong> Agar hum header.php mein kuch tabdeel karenge, toh woh har page par badal jayega!
        </div>
    </div>

    <?php 
    // Footer ko shamil karna
    require 'footer.php'; 
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>