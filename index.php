<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/vnd.microsoft.icon" href="public/favicon.ico" >
    <title>Chagas Harmonization Tool</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="js/dark-mode.js"></script>
    <script defer src="js/form-modifier.js"></script>
</head>
<body class="bg-white text-gray-900">
    
  <?php
    include "components/navbar.php";
  ?>
  <?php // Dynamic HTML content will be generated in the same page
    require_once 'controllers/Controller.php';
    (new Controller())->processRequest();
  ?>
    
</body>
</html>

