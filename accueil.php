<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mairie de Sacré-Cœur - Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🇸🇳 MAIRIE DE SACRÉ-CŒUR</a>
            <p>Bienvenue dans votre espace personnel</p>
        </div>
    </nav>

    <div class="container text-center py-5">
        <h1 class="display-4 fw-bold mb-4">Service d'État Civil en ligne</h1>
        <p class="lead mb-5">Effectuez vos démarches sans vous déplacer.</p>
        
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card shadow border-0 p-4">
                    <h3><img src="image/papier.jpg" alt="image" style="width: 50px; height: 50px;"> Demande d'Extrait</h3>
                    <p>Déjà enregistré ? Commandez votre document.</p>
                    <a href="demande.php" class="btn btn-primary">Faire une demande</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow border-0 p-4">
                    <h3><img src="image/bebe.webp" alt="image" style="width: 50px; height: 50px;"> Déclaration</h3>
                    <p>Enregistrez une nouvelle naissance.</p>
                    <a href="declarer.php" class="btn btn-success">Déclarer un enfant</a>
                </div>
            </div>
        </div>
    </div>
     <footer class="bg-primary text-white py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-6 col-md-3 mb-4 mb-md-0">
                <h6 class="text-uppercase fw-bold">🇸🇳 Mairie</h6>
                <small class="opacity-75">
                    Centre de Santé Sacré Cœur<br>
                    Digitalisation État Civil
                </small>
            </div>
            <div class="col-6 col-md-3 mb-4 mb-md-0">
                <h6 class="text-uppercase fw-bold">Accueil</h6>
                <ul class="list-unstyled mb-0">
                    <li><a href="#" class="text-white text-decoration-none opacity-75">Demander un Extrait</a></li>
                    <li><a href="#" class="text-white text-decoration-none opacity-75">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="text-uppercase fw-bold">Contact</h6>
                <div class="d-flex gap-3 fs-5">
                    <i class="bi bi-facebook"></i>
                    <i class="bi bi-twitter"></i>
                    <i class="bi bi-instagram"></i>
                </div>
            </div>
        </div>
        <hr class="border-light opacity-25 mt-4">
        <div class="text-center">
            <small class="opacity-50">votre mairie au besoin de son peuple</small>
        </div>
    </div>
</footer>
</body>
</html>