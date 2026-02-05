<?php 


function enregistrer_categorie(){
    global $bdd;
    global $message;
    preg_match("/([^A-Za-z0-9]\s)/", $_POST['nom_categorie'], $result);
        if(empty($_POST['nom_categorie']) || !empty($result)){
            $message = "Le nom de la catégorie doit etre une chaine de caractères alphanumériques !";
        }else{
            require_once __DIR__ . "/includes/bdd.php";
            $requete = $bdd->prepare('INSERT INTO webcms.categories(nom_categorie) VALUES(:nom_categorie)');

            $requete->bindValue('nom_categorie', $_POST['nom_categorie']);
            $result=$requete->execute();
            if(!$result){
               $message = "Un probleme est survenu, la catégorie n'a pas été enregistré ! ";
            }else{
                $message ="La catégorie a bien été enregistrée";
            }
        
    }

}


function supprimer_categorie(){
    global $bdd;
    global $message2;
    $id_categorie_supp=$_GET['supprimer'];
    $req = "DELETE FROM webcms.categories WHERE id_categorie='$id_categorie_supp' ";
    $result1=$bdd->exec($req);

    if(!$result1){
        $message2= "UN problème est survenu, la catégorie n'a pas été supprimée !";
    }else{
        $message2="La catégorie a bien été supprimée";
    }
}

function afficher_categories(){
global $bdd;
global $message1;
    $requete="SELECT * FROM webcms.categories ORDER BY id_categorie ASC";

                                        $result= $bdd->query($requete);
                                        if(!$result){
                                            $message="La récupération des données a rencontrée un problème!";
                                            echo '<center styple="color:red;">'.$message1. '</center><br><br>';
                                        }else{
                                            while($ligne=$result->fetch(PDO::FETCH_ASSOC)){
                                                $nom_categorie = $ligne['nom_categorie'];
                                                $id_categorie = $ligne['id_categorie'];

                                                

                                                echo "<tr>
                                            <td>$nom_categorie</td>
                                            <td><a href='categories.php?supprimer=$id_categorie'>Suppimer</a></td>

                                            <td><a href='categories.php?modifier=$id_categorie'>Modifier</a></td>
                                        </tr>";
                                            }
                                        }


}

function recuperer_categorie_modif(){
    global $bdd;
    global $id_categorie_modif;
    global $data;
    $id_categorie_modif=$_GET['modifier'];
        $req2= "SELECT * FROM webcms.categories WHERE id_categorie ='$id_categorie_modif'";
        $result2= $bdd->query($req2);
        $data =$result2->fetch(PDO::FETCH_ASSOC);


        $nom_categorie_modif= $data['nom_categorie'];

}

function modifier_categorie(){

    global $bdd;
    global $message3;
    preg_match("/([^A-Za-z0-9]\s)/", $_POST['nom_categorie_modif'], $result);
        if(empty($_POST['nom_categorie_modif']) || !empty($result)){
            $message3 = "Le nom de la catégorie doit etre une chaine de caractères alphanumériques non vide !";
        }else{
            require_once __DIR__ . "/includes/bdd.php";
            $req3=$bdd->prepare('UPDATE webcms.categories SET nom_categorie=:nom_categorie_modif WHERE id_categorie =:id_categorie_modif');
            $req3->bindValue('nom_categorie_modif', $_POST['nom_categorie_modif']);
            $req3->bindValue('id_categorie_modif', $_POST['id_categorie_modif']);
            $result3=$req3->execute();
            if(!$result){
               $message3 = "Un probleme est survenu, la catégorie n'a pas été modifié ! ";
            }else{
                $message3 ="La catégorie a bien été modifié";
            }
        
    }
}

function enregistrer_nouveau_article(){

    global $bdd;
    global $message;

    if(isset($_POST['ajouter_article'])){

        if(empty($_POST['titre_article'])){
            $message = "Le titre de l'article doit être une chaîne de caractères non vide.";
        
        }elseif(empty($_POST['mot_cles_article'])){
            $message = "Précisez au moins un mot clé pour l'article !";

        }elseif(empty($_POST['contenu_article'])){
            $message = "Le contenu de l'article doit être une chaîne de caractères non vide.";

        }elseif(empty($_POST['nom_categorie_article'])){
            $message = "Choisissez une catégorie pour votre article.";

        }elseif(empty($_FILES['image_article']['name'])){
            $message = "Veuillez sélectionner une image pour votre article (jpeg, jpg ou png).";

        }else{

            // Vérification du type MIME de l'image
            if(preg_match("#jpeg|png|jpg#", $_FILES['image_article']['type'])){

                

                // Générer un nom unique pour l’image
                $token = bin2hex(random_bytes(10)); 
                $nouveau_nom_image = $token . "_" . $_FILES['image_article']['name'];

                // Emplacement stockage image
                $path = "../img/images_articles/";
                move_uploaded_file($_FILES['image_article']['tmp_name'], $path . $nouveau_nom_image);

                // Récupération ID catégorie (déjà dans <option value="id">)
                $id_categorie = $_POST['nom_categorie_article'];

                $aujourdhui = date("Y-m-d");
                $id_auteur = $_SESSION['id_utilisateur'];

                // Préparation requête insertion
                $requete = $bdd->prepare('INSERT INTO webcms.articles(
                    titre_article, date_article, contenu_article, tags_article, 
                    image_article, id_categorie, id_auteur, statut_article
                ) 
                VALUES(
                    :titre_article, :date_article, :contenu_article, :tags_article, 
                    :image_article, :id_categorie, :id_auteur, :statut_article
                )');

                $requete->bindValue(':titre_article', $_POST['titre_article']);
                $requete->bindValue(':date_article', $aujourdhui);
                $requete->bindValue(':contenu_article', $_POST['contenu_article']);
                $requete->bindValue(':tags_article', $_POST['mot_cles_article']);
                $requete->bindValue(':image_article', $nouveau_nom_image);
                $requete->bindValue(':id_categorie', $id_categorie);
                $requete->bindValue(':id_auteur', $id_auteur);
                $requete->bindValue(':statut_article', "Publié");

                // Exécution
                $result = $requete->execute();

                if(!$result){
                    $message = "Un problème est survenu et l'article n'a pas été soumis à la publication.";
                }else{
                    $message = "L'article a été publié.";
                }

            }else{
                $message = "L'image doit être en jpeg, jpg ou png.et sa taille ne doit pas dépassé 1MO";
            }
        }
    }
}
//Gestion articles
function afficher_articles() {
    global $bdd;
    global $message1;

    $requete1 = "SELECT * FROM webcms.articles ORDER BY id_article ASC";
    $result1  = $bdd->query($requete1);

    if (!$result1) {
        $message1 = "La récupération des données a rencontré un problème !";
        echo '<center style="color:red;">'.$message1.'</center><br><br>';
        return;
    }

    while ($ligne = $result1->fetch(PDO::FETCH_ASSOC)) {
        $titre_article  = $ligne['titre_article'];
        $id_article     = $ligne['id_article'];
        $id_auteur      = $ligne['id_auteur'];
        $date_article   = $ligne['date_article'];
        $id_categorie   = $ligne['id_categorie'];
        $tags_article   = $ligne['tags_article'];
        $statut_article = $ligne['statut_article'];
        $image_article  = $ligne['image_article'];

        // Récupération de l'auteur
        // Auteur
$requete2 = "SELECT * FROM webcms.utilisateurs WHERE id_utilisateur = $id_auteur";
$result2  = $bdd->query($requete2);
$ligne_auteur = $result2->fetch(PDO::FETCH_ASSOC);

// Si aucun auteur trouvé
if (!$ligne_auteur) {
    $nom_auteur = "Auteur inconnu";
    $prenom_auteur = "";
} else {
    $nom_auteur     = $ligne_auteur['nom_utilisateur'];
    $prenom_auteur  = $ligne_auteur['prenom_utilisateur'];
}

// Catégorie
$requete3 = "SELECT * FROM webcms.categories WHERE id_categorie = $id_categorie";
$result3  = $bdd->query($requete3);
$ligne_categorie = $result3->fetch(PDO::FETCH_ASSOC);

if (!$ligne_categorie) {
    $nom_categorie = "Catégorie inconnue";
} else {
    $nom_categorie = $ligne_categorie['nom_categorie'];
}



        $date_article=date('d-m-Y', strtotime($date_article));

        echo "<tr>
        <td>{$titre_article}</td>
        <td>{$nom_auteur} {$prenom_auteur}</td>
        <td>{$date_article}</td>
        <td>{$nom_categorie}</td>
        <td>{$tags_article}</td>
        <td>{$statut_article}</td>
        <td><img width='50' src='../img/images_articles/{$image_article}' alt='image'></td>
        <td><a href='articles.php?supprimer={$id_article}'>Supprimer</a></td>
        <td><a href='modifier_article.php?modifier={$id_article}'>Modifier</a></td>
        

    </tr>";

    }
}

function supprimer_article(){
    global $bdd;
    global $message;


    $id_article_supp=$_GET['supprimer'];
    $req = "DELETE FROM webcms.articles WHERE id_article='$id_article_supp' ";
    $result=$bdd->exec($req);

    if(!$result){
        $message= "Un problème est survenu, l'article n'a pas été supprimée !";
    }else{
        $message="L'article a bien été supprimée";
    }
}







?>