<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="public/pattern.png" >
    <title>Chagas Harmonization Tool</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {},
        }
      }
    </script>
</head>
<body class="flex flex-col min-h-screen bg-gray-100 dark:bg-gray-900 transition-colors duration-200">

    <?php
      include "components/navbar.php";
    ?>

    <main class="flex-grow">
      <?php // Dynamic HTML content will be generated in the same page
        require_once 'controllers/Controller.php';
        (new Controller())->processRequest();
      ?>
    </main>

    <?php
      include "components/footer.php";
    ?>

    <script defer src="js/script.js"></script>
    <script defer src="js/i18n.js"></script>
    <script defer src="js/results-data.js"></script>
</body>
</html>

