<?php
include 'biorritme.php';

if (!isset($_POST['nomusuari']) || !isset($_POST['datanaixement'])) {
    die("Error: dades no rebudes");
}

$nom = $_POST['nomusuari'];
$dataNaixement = $_POST['datanaixement'];

if (empty($dataNaixement)) {
    die("Error: data de naixement buida");
}

$biorritme = new Biorritme($dataNaixement, $nom);

$resultats = $biorritme->calculBiorritme();

$biorritme->saveCalculBiorritmeToJson($resultats);

$taula = $biorritme->tableCalculBiorritmeJsonFile();

$today = new DateTime();
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Resultat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen p-6">

<div class="max-w-3xl mx-auto space-y-6">

    <div class="text-center">
        <h2 class="text-3xl font-bold">Resultat del biorritme</h2>
        <h1 class="text-xl mt-2">Hola <?php echo $nom; ?></h1>
        <p class="text-gray-400">Data actual: <?php echo $today->format('d/m/Y'); ?></p>
        <a href="index.html" class="text-blue-400 underline">Torna enrere</a>
    </div>

    <div class="grid gap-4">

        <div class="bg-gray-800 p-4 rounded">
            <h3 class="text-lg font-semibold text-blue-400">Físic</h3>
            <p><?php echo round($resultats['Fisic'], 3); ?></p>
        </div>

        <div class="bg-gray-800 p-4 rounded">
            <h3 class="text-lg font-semibold text-purple-400">Emotiu</h3>
            <p><?php echo round($resultats['Emotiu'], 3); ?></p>
        </div>

        <div class="bg-gray-800 p-4 rounded">
            <h3 class="text-lg font-semibold text-indigo-400">Intel·lectual</h3>
            <p><?php echo round($resultats['Intelectual'], 3); ?></p>
        </div>

    </div>

    <div>
        <h2 class="text-xl font-bold mb-2">Històric</h2>
        <?php echo $taula; ?>
    </div>

</div>

</body>
</html>