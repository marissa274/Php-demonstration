<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/htmx.org@2.0.7/dist/htmx.min.js"></script>
    <title>Document</title>
</head>
<body>
    <h1 id="page-title"> HTMX</h1>
    <button 
    hx-get="./click.php" 
    hx-target= "#page-title"
     hx-swap="innerHTML">
     Click me</button>
     
</body>
</html>