<?php
session_start();
if(!isset($_SESSION["categories"])){


 $_SESSION["categories"]= [
    [
        "id" => 1,
        "libelle" => "Fournitures scolaires"
    ],
    [
        "id" => 2,
        "libelle" => "Accessoires informatiques"
    ],
    [
        "id" => 3,
        "libelle" => "Informatique"
    ]
];
}
if(!isset($_SESSION["articles"])){


$_SESSION["articles"] = [
    [
        "id" => 1,
        "libelle" => "Cahier 200 pages",
        "prix" => 1500,
        "stock" => 50,
        "categorie_id" => 1
    ],
    [
        "id" => 2,
        "libelle" => "Stylo bleu",
        "prix" => 300,
        "stock" => 200,
        "categorie_id" => 1
    ],
    [
        "id" => 3,
        "libelle" => "Sac à dos",
        "prix" => 8500,
        "stock" => 15,
        "categorie_id" => 1
    ],
    [
        "id" => 4,
        "libelle" => "Clavier USB",
        "prix" => 12000,
        "stock" => 10,
        "categorie_id" => 2
    ],
    [
        "id" => 5,
        "libelle" => "Souris sans fil",
        "prix" => 7500,
        "stock" => 25,
        "categorie_id" => 2
    ],
    [
        "id" => 6,
        "libelle" => "Clé USB 32Go",
        "prix" => 3500,
        "stock" => 40,
        "categorie_id" => 2
    ],
    [
        "id" => 7,
        "libelle" => "Ordinateur portable",
        "prix" => 350000,
        "stock" => 0,
        "categorie_id" => 3
    ],
    [
        "id" => 8,
        "libelle" => "Écouteurs",
        "prix" => 2500,
        "stock" => 60,
        "categorie_id" => 2
    ],
    [
        "id" => 9,
        "libelle" => "Chargeur téléphone",
        "prix" => 4000,
        "stock" => 35,
        "categorie_id" => 2
    ],
    [
        "id" => 10,
        "libelle" => "Imprimante",
        "prix" => 95000,
        "stock" => 0,
        "categorie_id" => 3
    ]
];
}

function getArticle(){
    return $_SESSION["articles"];
}

function getCategorie(){
    return $_SESSION["categories"];
}
function searchCategorie(array $article,array $categories){
       foreach($categories as $key=>$categorie){
        if($article['categorie_id'] == $categorie['id']){
            return $categorie['libelle'];
            break;
        }
    }
    return null;
}

