<?php require_once __DIR__ . "/includes/header_admin.php";    ?>
<?php require_once __DIR__ . "/includes/bdd.php"; ?>
<?php require_once __DIR__ . "/fonctions.php";    ?>



<?php

$id_article_modif = $_GET['modifier'];

// --- Récupération de l'article ---
$requete = "SELECT * FROM articles WHERE id_article = ?";
$stmt = $bdd->prepare($requete);
$stmt->execute([$id_article_modif]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);


// --- Récupération de la catégorie ---
$id_categorie = $data['id_categorie'];

// IMPORTANT : ne pas mettre webcms.categories
$requete_categorie = "SELECT * FROM categories WHERE id_categorie = '$id_categorie'";
$result_categorie = $bdd->query($requete_categorie);

// TEST D'ERREUR SQL (comme tu l'as demandé)
if (!$result_categorie) {
    echo "<pre>";
    var_dump($bdd->errorInfo());
    echo "</pre>";
    die("Erreur SQL détectée.");
}

$data_categorie = $result_categorie->fetch(PDO::FETCH_ASSOC);

$nom_categorie_modif = $data_categorie['nom_categorie'];

?>



<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

       <?php require_once __DIR__ . "/includes/sidebar_left_admin.php";    ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <?php require_once __DIR__ . "/includes/topbar_admin.php";    ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Modification des articles</h1>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header">
                        <?php if (isset($message)) echo "<p style='color:red;'>$message</p>"; ?>
                        <h3 class="text-center font-weight-light my-4">Modifier article</h3>
                        <?php echo $id_article_modif; ?>
                    </div>

                    <div class="card-body">
                        <form action="ajouter_article.php" method="post" enctype="multipart/form-data">

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <label for="inputTitre">Titre</label>
                                                    <input class="form-control" id="inputTitre" type="text" name="titre_article" value="<?= $data['titre_article'] ?>" />
                                                    
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <label for="inputTags">Mots clés</label>
                                                    <input class="form-control" id="inputTags" type="text" name="mot_cles_article"  value="<?= $data['tags_article'] ?>"
/>
                                                    
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-floating mb-3">
                                            <label for="summernote">Contenu de l'article</label>
                                            <textarea class="form-control" id="summernote" name="contenu_article" rows="3"><?= $data['contenu_article'] ?>
                                                
                                            </textarea>
                                             <script>
      $('#summernote').summernote({
        placeholder: '',
        tabsize: 2,
        height: 100
      });
    </script>
                                            
                                        </div>

                                        

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <label for="categorie">Catégorie</label>
                                                   <select class="form-control" name="nom_categorie_article" id="categorie">
    <?php echo "<option value='$nom_categorie_modif' selected>";?></option>

    <?php
    require_once __DIR__ . "/includes/bdd.php";

    $requete = "SELECT * FROM webcms.categories ORDER BY id_categorie ASC";
    $result  = $bdd->query($requete);

    if (!$result) {
        echo '<center style="color:red;">Erreur lors de la récupération des catégories.</center>';
    } else {
        while ($ligne = $result->fetch(PDO::FETCH_ASSOC)) {
            $nom_categorie = $ligne['nom_categorie'];
            $id_categorie  = $ligne['id_categorie'];

            echo "<option value='$id_categorie'>$nom_categorie</option>";
        }
    }
    ?>
</select>






                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <label for="statut_article">Statut de l'article</label>
                                                    <input class="form-control" id="statut_article" type="text" name="statut_article" />
                                                    
                                                </div>
                                            </div>
                                            

                                            <div class="col-md-6">
                                                <div>
                                                    <label for="image_article">Image article</label>
                                                    <input type="hidden" name="MAX_FILE_SIZE" value="1000000" />
                                                    <input type="file" id="image_article" name="image_article">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-4 mb-0">
                                            <div class="d-grid">
                                                <input type="submit" name="modifier_article" value="Soumettre" class="btn btn-primary btn-block">
                                            </div>
                                        </div>

                                    </form>
                    </div> <!-- fin .card-body -->

                </div> <!-- fin .card -->
            </div> <!-- fin .col-lg-5 -->
        </div> <!-- fin .row -->
    </div> <!-- fin .container -->

    <br><br><br>



    
   

        
     
</div>
<!-- /.container-fluid -->

                <!-- /.container-fluid -->
<br><br><br>
            </div>
            <!-- End of Main Content -->
              <?php require_once __DIR__ . "/includes/footer.php"; ?>

            <!-- Footer -->
            
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <?php require_once __DIR__ . "/includes/mode_deconnexion.php";  ?>
    <!-- Bootstrap core JavaScript-->
    <?php require_once __DIR__ . "/includes/bootstrap_js.php"; ?>
</body>

</html>