<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page ?? 'NovaCraft Studio'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <header class="bg-white shadow-md">
            <nav class="container mx-auto flex justify-between items-center py-4">
            <h1 class="text-2xl font-bold text-blue-600">DigitalWave</h1>
            <ul class="flex space-x-6">
                <li><a href="index.php?page=home">Accueil</a></li>
                <li><a href="index.php?page=services">Services</a></li>
                <li><a href="index.php?page=about">À propos</a></li>
                <li><a href="index.php?page=contact">Contact</a></li>
            </ul>
            </nav>
    </header>