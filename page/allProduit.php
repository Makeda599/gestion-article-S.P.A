<?php 
if(isset($_REQUEST["envoyer"])){
    $id = count($articles)+1;
    $libelle = $_REQUEST["libelle"];
    $prix = $_REQUEST["prix"];
    $stock = $_REQUEST["stock"];
    $categorie_id = $_REQUEST["categorie_id"];

    $article =[
        "id" => $id,
        "libelle" => $libelle,
        "prix" => $prix,
        "stock" => $stock,
        "categorie_id" => $categorie_id       
    ];
    $_SESSION["articles"][] = $article;
    $articles = getArticle();
}


?>
    <div class=" border border-black flex flex-wrap items-center justify-center h-[90vh] gap-10">
            <table class="w-[90%] h-[80%] text-center">
                <thead  class="border bg-fuchsia-200 border-sky-500 w-[20%] h-[10%]">
                    <tr class="border">
                        <th >Libelle</th>
                        <th>prix </th>
                        <th>stock</th>
                        <th>categorie</th>
                    </tr>
                </thead>
                <tbody class=" border-sky-500 ">
                    <?php  foreach($articles as $key=>$article):?>
                        <?php $libelleCategorie =searchCategorie( $article, $categories) ?>
                        <tr>
                            <td class = 'border border-default'><?= $article['libelle'] ?></td>
                            <td class = 'border border-default'><?= $article['prix'] ?></td>
                            <td class = 'border border-default'><?= $article['stock']?></td>
                            <td class = 'border border-default'><?= $libelleCategorie ?></td>
                        </tr>
                    <?php endforeach;?>
                </tbody>
            </table>
       

    </div>
