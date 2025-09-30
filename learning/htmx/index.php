<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/htmx.org@2.0.7/dist/htmx.min.js"></script>
    <title>Document</title>
</head>
<body>
    <h1> HTMX</h1>
    <button 
    hx-get="./click.php" 
    hx-target= "previous h1"
     hx-swap="innerHTML">
     Click me</button>


     <h1>
        Random
     </h1>
     <button HX-get="./random.php"
      hx-target="next p > span"
      hx-trigger="load, click  delay:500ms"
       hx-swap="innerHTML">
        Generate number </button>

     <p>Nombre: <span></span></p>

</body>
</html>