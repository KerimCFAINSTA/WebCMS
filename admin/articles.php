<?php require_once __DIR__ . "/includes/header_admin.php";    ?>
<?php require_once __DIR__ . "/fonctions.php";    ?>


<?php
require_once __DIR__ . "/includes/bdd.php"; 

if(isset($_GET['supprimer']) && $_GET['supprimer']!=""){
    supprimer_article();
}




?>

<?php
//Enregistrement d'une nouvelle catégorie


if(isset($_POST['enregistrer_categorie'])){

    enregistrer_categorie();
   


}







//Suppression d'une catégorie

require_once __DIR__ . "/includes/bdd.php";

if(isset($_GET['supprimer'])){
    
    supprimer_categorie();
}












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
    <h1 class="h3 mb-4 text-gray-800">Articles</h1>

    <?php if(isset($message)) echo "<center style='color:blue;'>$message</center>";?>

        














    








    <!-- DataTales Article -->
     <div class="row justify-content-center">
     <div class="col-lg-10" >
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Articles</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Titre</th>
                                            <th>Auteur</th>
                                            <th>Date</th>
                                            <th>Catégorie</th>
                                            <th>Mots clés</th>
                                            <th>Statut</th>
                                            <th>Image</th>
                                            <th>Supprimer</th>
                                            <th>Modifier</th>
                                            
                                            
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        <?php
                                        require_once __DIR__ . "/includes/bdd.php";

                                        afficher_articles();


?>
                                        
                                        
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    </div>
    

</div>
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