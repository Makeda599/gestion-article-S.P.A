    <?php 
        define("WEBROOT","http://localhost:8000/");
        require_once("../function/function.php");
        require_once("nav.php");

        $page = "allProduit";
        if(isset($_GET["page"])){
            $page = $_GET["page"];
        }

        if($page == "allProduit"){
            $articles = getArticle();
            $categories = getCategorie();
            require_once("allProduit.php");
        }else if($page == "ajoutProduit"){
            $categories = getCategorie();
            require_once("ajoutProduit.php");
        }else if($page == "card"){
            $articles = getArticle();
            $categories =getCategorie();
            require_once("card.php");
        }else if($page == "categorie"){
            $categories = getCategorie();
            require_once("categorie.php");
        }else {
            echo "page introuvable";
        }
    ?>
</body>
</html>