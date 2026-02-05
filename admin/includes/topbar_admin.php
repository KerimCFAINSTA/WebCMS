<?php
// Toujours ouvrir la session AVANT toute utilisation de $_SESSION
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ----- DEBUG : À activer si tu veux voir la session ----- */

// Pour activer le debug, décommente la ligne ci-dessous :


// --------------------------------------------------------------------
// IMPORTANT : $photo doit être défini APRÈS session_start()
// --------------------------------------------------------------------
$photo = (!empty($_SESSION['photo_utilisateur']))
    ? $_SESSION['photo_utilisateur']
    : 'default.png'; // photo par défaut si aucune photo en session

?>

<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Search -->
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                aria-label="Rechercher..." aria-describedby="basic-addon2">
            <div class="input-group-append">
                <button class="btn btn-primary" type="button">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">

        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                <!-- Username -->
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                    <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : "Utilisateur"; ?>
                </span>

                <!-- Photo de profil -->
                <img class="img-profile rounded-circle"
                     src="/webcms/img/photo_profil/<?php echo $photo; ?>"
                     alt="Photo de profil">

            </a>

            <!-- Dropdown menu -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                 aria-labelledby="userDropdown">

                <a class="dropdown-item" href="/webcms/profil.php">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Profil
                </a>

                <div class="dropdown-divider"></div>

                <a class="dropdown-item" href="/webcms/logout.php">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Déconnexion
                </a>

            </div>
        </li>

    </ul>

</nav>
