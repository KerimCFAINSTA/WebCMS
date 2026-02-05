<?php require_once __DIR__ . "/includes/header_admin.php";    ?>
<?php require_once __DIR__ . "/fonctions.php";    ?>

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
    <h1 class="h3 mb-4 text-gray-800">Catégories</h1>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header">
                        <?php if (isset($message)) echo "<p style='color:red;'>$message</p>"; ?>
                        <h3 class="text-center font-weight-light my-4">Nouvelle catégorie</h3>
                    </div>

                    <div class="card-body">
                        <form action="" method="post">
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputNomCategorie" type="text" name="nom_categorie">
                                <label for="inputNomCategorie">Nom catégorie</label>
                            </div>

                            

                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                
                                <input type="submit" name="enregistrer_categorie" class="btn btn-primary" value="Enregistrer">
                            </div>
                        </form>
                    </div> <!-- fin .card-body -->

                </div> <!-- fin .card -->
            </div> <!-- fin .col-lg-5 -->
        </div> <!-- fin .row -->
    </div> <!-- fin .container -->

    <br><br><br>



    
    <?php
    //modification d'une categorie
    if(isset($_GET['modifier'])){

        recuperer_categorie_modif();

        //Update au niveau de la base de donnée 
        if(isset($_POST['modifier_categorie'])){

    modifier_categorie();



}

        ?>

        <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header">
                        <?php if (isset($message)) echo "<p style='color:red;'>$message</p>"; ?>
                        <h3 class="text-center font-weight-light my-4">Modifier catégorie</h3>
                    </div>

                    <div class="card-body">
                        <form action="" method="post">
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputNomCategorie" type="text" name="nom_categorie_modif" value="<?=$data['nom_categorie']?>">
                                <label for="inputNomCategorie">Nom catégorie</label>

                                <input type="hidden" name="id_categorie_modif" value="<?=$id_categorie_modif?>">
                            </div>

                            

                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                
                                <input type="submit" name="modifier_categorie" class="btn btn-primary" value="Modifier">
                            </div>
                        </form>
                    </div> <!-- fin .card-body -->

                </div> <!-- fin .card -->
            </div> <!-- fin .col-lg-5 -->
        </div> <!-- fin .row -->
    </div> <!-- fin .container -->
    <br><br><br>
<?php



    }

    ?>













    







<?php if(isset($message2)) echo '<center style="color:blue;">'.$message2.'</center><br><br>'; ?>
    <!-- DataTales Example -->
     <div class="row justify-content-center">
     <div class="col-lg-8" >
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Catégories</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nom de la catégorie</th>
                                            <th>Supprimer</th>
                                            <th>Modifier</th>
                                            
                                            
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        <?php
                                        require_once __DIR__ . "/includes/bdd.php";

                                        afficher_categories();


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