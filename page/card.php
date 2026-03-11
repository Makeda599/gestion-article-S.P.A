<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body class="bg-gray-100">

    <div class="h-[80vh] flex flex-wrap justify-center">

        <h2 class="w-[100%] text-2xl font-bold m-5">Liste des produits</h2>

        <div class="w-[80%] grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <?php foreach ($articles as $article): ?>

                <?php $categorie = searchCategorie($article, $categories); ?>

                <div class="bg-white shadow-lg rounded-lg p-5">

                    <h2 class="text-lg font-bold"><?= $article['libelle'] ?></h2>

                    <p class="text-gray-600">Prix : <?= $article['prix'] ?> FCFA</p>

                    <p class="text-gray-600">Stock : <?= $article['stock'] ?></p>

                    <p class="text-fuchsia-600 font-semibold">
                        Catégorie : <?= $categorie ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</body>

</html>