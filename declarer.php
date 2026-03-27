<?php
include('config.php');
session_start();

// Protection de la session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$message = "";

if (isset($_POST['soumettre_declaration'])) {
    // 1. RÉCUPÉRATION DES DONNÉES (Ajout du Numéro de Registre)
    $num_reg    = mysqli_real_escape_string($_connect, $_POST['num_registre']);
    $nom_enfant = mysqli_real_escape_string($_connect, $_POST['nom_enfant']);
    $date_n     = $_POST['date_naissance'];
    $heure_n    = $_POST['heure_naissance'];
    $lieu       = mysqli_real_escape_string($_connect, $_POST['lieu_naissance']);
    $sexe       = $_POST['sexe'];
    
    $pere       = mysqli_real_escape_string($_connect, $_POST['nom_pere']);
    $prof_p     = mysqli_real_escape_string($_connect, $_POST['profession_pere']);
    
    $mere       = mysqli_real_escape_string($_connect, $_POST['nom_mere']);
    $prof_m     = mysqli_real_escape_string($_connect, $_POST['profession_mere']);
    
    $domicile   = mysqli_real_escape_string($_connect, $_POST['domicile_parents']);
    $declarant  = mysqli_real_escape_string($_connect, $_POST['nom_declarant']);
    $lien       = mysqli_real_escape_string($_connect, $_POST['lien_parente']);

    // 2. INSERTION DANS LA TABLE (Assure-toi que la colonne num_registre existe en BDD)
    $sql = "INSERT INTO declarations (
        num_registre, nom_enfant, date_naissance, heure_naissance, lieu_naissance, sexe, 
        nom_pere, profession_pere, nom_mere, profession_mere, 
        domicile_parents, nom_declarant, lien_parente
    ) VALUES (
        '$num_reg', '$nom_enfant', '$date_n', '$heure_n', '$lieu', '$sexe', 
        '$pere', '$prof_p', '$mere', '$prof_m', 
        '$domicile', '$declarant', '$lien'
    )";

    if (mysqli_query($_connect, $sql)) {
        $message = "<div class='alert alert-success shadow'>✅ Félicitations ! L'acte n°<strong>$num_reg</strong> pour <strong>$nom_enfant</strong> a été enregistré.</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Erreur SQL : " . mysqli_error($_connect) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déclaration de Naissance - Sacré-Cœur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #3a81e4; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .form-container { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .section-title { border-bottom: 2px solid #1B305E; padding-bottom: 5px; margin-top: 25px; font-weight: bold; color: #1B305E; }
        .btn-submit { background-color: #D4AF37; color: black; font-weight: bold; border: none; padding: 15px; transition: 0.3s; }
        .btn-submit:hover { background-color: #B8962E; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 form-container p-4 p-md-5">
            
            <div class="text-center mb-4">
                <img src="image/logomairie.jpg" alt="Logo Mairie" style="width: 80px;" onerror="this.src='https://via.placeholder.com/80?text=MAIRIE'">
                <h2 class="fw-bold mt-3">FORMULAIRE DE DÉCLARATION DE NAISSANCE</h2>
                <?php echo $message; ?>
            </div>

            <form action="declarer.php" method="POST">
                
                <h5 class="section-title text-uppercase small"><i class="bi bi-hash"></i> Référence Officielle</h5>
                <div class="mb-3">
                    <label class="form-label fw-bold small">Numéro de Registre (Ex: 125/2026) :<span class="required">*</span></label>
                    <input type="text" name="num_registre" class="form-control border-primary" placeholder="Saisir le numéro d'acte" required>
                </div>

                <h5 class="section-title text-uppercase small"><i class="bi bi-person-fill"></i> L'Enfant</h5>
                <div class="mb-3">
                    <label class="form-label fw-bold small">Nom Complet de l'Enfant :<span class="required">*</span></label>
                    <input type="text" name="nom_enfant" class="form-control" placeholder="Prénom(s) et NOM" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Date de Naissance :<span class="required">*</span></label>
                        <input type="date" name="date_naissance" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Heure de Naissance :<span class="required">*</span></label>
                        <input type="time" name="heure_naissance" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Lieu de Naissance :<span class="required">*</span></label>
                    <input type="text" name="lieu_naissance" class="form-control" value="Centre de Santé Sacré Cœur" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small d-block">Sexe :<span class="required">*</span></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="sexe" id="m" value="Masculin" checked>
                        <label class="form-check-label" for="m">Masculin</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="sexe" id="f" value="Féminin">
                        <label class="form-check-label" for="f">Féminin</label>
                    </div>
                </div>

                <h5 class="section-title text-uppercase small"><i class="bi bi-people-fill"></i> Les Parents</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Nom Complet du Père<span class="required">*</span></label>
                        <input type="text" name="nom_pere" class="form-control" placeholder="Prénom et NOM" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Profession du Père</label>
                        <input type="text" name="profession_pere" class="form-control">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Nom Complet de la Mère<span class="required">*</span></label>
                        <input type="text" name="nom_mere" class="form-control" placeholder="Prénom et NOM" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Profession de la Mère</label>
                        <input type="text" name="profession_mere" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Domicile des Parents</label>
                    <input type="text" name="domicile_parents" class="form-control">
                </div>

                <h5 class="section-title text-uppercase small"><i class="bi bi-info-circle"></i> Le Déclarant</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Nom Complet du Déclarant</label>
                        <input type="text" name="nom_declarant" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Lien de Parenté</label>
                        <input type="text" name="lien_parente" class="form-control">
                    </div>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted small">Assurez-vous que les informations concordent avec le certificat médical.</p>
                    <button type="submit" name="soumettre_declaration" class="btn btn-submit w-100 rounded-pill shadow-sm">
                        <i class="bi bi-cloud-upload"></i> SOUMETTRE LA DÉCLARATION
                    </button>
                    <div class="mt-3">
                        <a href="accueil.php" class="text-decoration-none text-secondary me-3 small">Retour Accueil</a>
                        <a href="admin_dashbord.php" class="text-decoration-none text-primary small">Tableau de bord Admin</a>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0 small">🇸🇳 Mairie de Sacré-Cœur - Système de Digitalisation de l'État Civil</p>
        <small class="opacity-50">© 2026 - Projet Club Informatique</small>
    </div>
</footer>

</body>
</html>