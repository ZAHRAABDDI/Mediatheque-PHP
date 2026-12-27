<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
$username = $_SESSION['username'];

require_once __DIR__ . "/db.php";

require_once __DIR__ . "/functions/ouvrages.php";
$search = $_GET['search'] ??  '';
$search = is_string($search) ? trim($search) : '';
$ouvrages = getOuvrages($pdo, $search);
$nombreOuvrages = count($ouvrages);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue - MédiathèqueConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/tailwind-config.js"></script>
</head>

<body class="bg-cream p-6">
    <h1 class="text-3xl font-bold text-primary mb-6">
        Catalogue des ouvrages</h1>

    <form method="get" class="flex flex-col sm:flex-row gap-3 mb-6">
        <input type="text" name="search" placeholder="Rechercher par titre ou auteur..." value="<?= e($search) ?>" class="flex-1 bg-white border border-secondary rounded-lg px-4 py-2">
        <button type="submit" class="bg-secondary text-white rounded-lg px-6 py-2 hover:bg-primary font-medium">Rechercher</button>

    </form>
    <?php if ($nombreOuvrages === 0): ?>
        <p class="bg-accent text-primary text-center p-2 rounded-lg">Aucun ouvrage trouvé</p>
    <?php else: ?>
        <div class="hidden lg:block">
            <table class="w-full bg-white border-collapse shadow-md text-left">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="px-4 py-3">Titre</th>
                        <th class="px-4 py-3">Auteur</th>
                        <th class="px-4 py-3">ISBN</th>
                        <th class="px-4 py-3">Année de publication</th>
                        <th class="px-4 py-3">Nombre d'exemplaires</th>
                        <th class="px-4 py-3">Catégories</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($ouvrages as $ouvrage): ?>
                        <tr class="border-b border-accent hover:bg-accent transition-colors">

                            <td class="px-4 py-3"><?= e($ouvrage['titre']) ?></td>
                            <td class="px-4 py-3"><?= e($ouvrage['auteur']) ?></td>
                            <td class="px-4 py-3"><?= e($ouvrage['ISBN']) ?></td>
                            <td class="px-4 py-3"><?= e($ouvrage['annee_publication']) ?></td>
                            <td class="px-4 py-3"><?= e($ouvrage['nombre_exemplaires']) ?></td>
                            <td class="px-4 py-3"><?= e($ouvrage['categories'] ?? 'Aucune catégorie') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:hidden gap-4">
            <?php foreach ($ouvrages as $ouvrage): ?>

                <div class="bg-white rounded-lg shadow-md p-4">
                    <h2 class="text-xl font-bold text-primary">
                        <?= e($ouvrage['titre']) ?>
                    </h2>
                    <p class="text-secondary mt-2">
                        Auteur : <?= e($ouvrage['auteur']) ?>
                    </p>
                    <p class="text-gray-600 mt-2">
                        ISBN : <?= e($ouvrage['ISBN']) ?>
                    </p>
                    <p class="text-gray-600 mt-2">
                        Année de publication : <?= e($ouvrage['annee_publication']) ?>
                    </p>
                     <p class="text-gray-600 mt-2">
                        Nombre d'exemplaires : <?= e($ouvrage['nombre_exemplaires']) ?>
                    </p>
                     <p class="bg-accent text-primary rounded-md p-2 mt-3">
                        categories : <?= e($ouvrage['categories'] ?? 'Aucune catégorie') ?>
                    </p>
                </div>

            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</body>

</html>