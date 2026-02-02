<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="public/favicon.png" >
    <title>Classify Chagas - ISGLOBAL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {},
        }
      }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body class="flex flex-col min-h-screen bg-white dark:bg-gray-800 transition-colors duration-200 font-['Poppins']">

    <?php
      include "components/navbar.php";
    ?>

    <main class="flex-grow">
      <?php // Dynamic HTML content will be generated in the same page
        require_once 'controllers/Controller.php';
        require_once 'bootstrap.php';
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

