
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="w-[100%] h-[80vh] bg-white  flex justify-center ">
        <form class="w-[40%] p-4 mt-10 text-lg flex flex-wrap justify-center shadow-md" action="WEBROOT?page=allProduit" method="post" >
            <div class="text-xl font-bold">FORMULAIRE D'AJOUT</div> 
            <input type="hidden" name="id" id="">
            <div class="w-[100%] gap-2  flex flex-wrap">
                <label for="" class="w-[90%]">Libelle :</label>
                <input type="text" name="libelle" id="" class="h-[40px] w-[100%] py-3 rounded-xl border border-gray-200 text-base focus:outline-none focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-100 transition placeholder-gray-300">
            </div>
            <div class="w-[50%] gap-2  flex flex-wrap">
                <label for="" class="w-[90%]">Prix :</label>
                <input type="text" name="prix" id="" class="h-[40px] w-[100%] py-3 rounded-xl border border-gray-200 text-base focus:outline-none focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-100 transition placeholder-gray-300">
            </div>
            <div class="w-[50%] gap-2  flex flex-wrap">
                <label for="" class="w-[90%]">Quantité en stock :</label>
                <input type="text" name="stock" id="" class="h-[40px] w-[100%] py-3 rounded-xl border border-gray-200 text-base focus:outline-none focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-100 transition placeholder-gray-300">
            </div>
            <div class="w-[100%] gap-2  flex flex-wrap">
                <label for="" class="w-[90%]">Categorie :</label>
                <select type="text" name="categorie_id" id="" class="h-[40px] w-[100%] py-3 rounded-xl border border-gray-200 text-base focus:outline-none focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-100 transition placeholder-gray-300">
                    <?php foreach($categories as $key => $categorie ): ?>
                    <option value="<?= $categorie['id']?>"><?= $categorie ['libelle'] ?></option>
                    <?php endforeach; ?>
                </select> 
            </div>
            <div class="w-[100%] gap-2  flex flex-wrap items-center justify-center">

                <button type="submit" name="envoyer"
                class="w-[100%]  h-[55%]  flex items-center justify-center gap-2 py-3 rounded-xl bg-fuchsia-600 text-white font-semibold text-sm hover:bg-fuchsia-700 transition shadow-md shadow-fuchsia-200">
                <i class="fa-solid fa-plus"></i> Ajouter l'article
                </button>
            </div>
        </form>
    </div>
    
</body>
</html>