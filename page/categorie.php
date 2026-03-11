<?php
if(isset($_REQUEST["envoyer"])){
    $id = count($categories) + 1;
    $libelle = $_REQUEST["libelle"];

    $cat=[
        'id'=>$id,
        'libelle'=>$libelle
    ];
    $_SESSION["categories"][]=$cat;
    $categories = getCategorie();
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="font-poppins ">
    <div class="  flex flex-wrap items-center justify-center h-[90vh] gap-10">
            <form class="w-[40%] p-4 mt-10 text-lg flex flex-wrap justify-center items-center shadow-md" action="WEBROOT?page=categorie" method="post" >
                <div class="text-xl font-bold">FORMULAIRE D'AJOUT CATEGORIE</div> 
                <div class="w-[100%] h-[80px] gap-2  flex flex-wrap items-center justify-center">

              
                    <input type="hidden" name="id" id="">
                    <div class="w-[50%] h-[80px] gap-2  flex flex-wrap   ">
                        <label for="" class="w-[90%]">Libelle :</label>
                        <input type="text" name="libelle" id="" class="h-[40px] w-[100%] py-3 rounded-xl border border-gray-200 text-base focus:outline-none focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-100 transition placeholder-gray-300">
                    
                    </div>
                    <div class="w-[40%] h-[80px] gap-2  flex flex-wrap items-end pb-1 justify-center">

                        <button type="submit" name="envoyer"
                        class="w-[60%]  h-[55%]  flex items-center justify-center gap-2 py-3 rounded-xl bg-fuchsia-600 text-white font-semibold text-sm hover:bg-fuchsia-700 transition shadow-md shadow-fuchsia-200">
                        <i class="fa-solid fa-plus"></i> Ajouter l'article
                        </button>
                    </div>
                </div>
            </form>
            <table class="w-[60%] h-[40%] text-center">
                <thead  class="border bg-fuchsia-200 border-sky-500 w-[20%] h-[15%]">
                    <tr class="border">
                        <th>Code</th>
                        <th >Libelle</th>
                    </tr>
                </thead>
                <tbody class=" border-sky-500 ">
                    <?php  foreach($categories as $key=>$categorie):?>
                        <tr>
                            <td class = 'border border-default'><?= $categorie['id'] ?></td>
                            <td class = 'border border-default'><?= $categorie['libelle'] ?> </td>
                        </tr>
                    <?php endforeach; ?>
                  
                </tbody>
            </table>
       

    </div>

</body>
</html>