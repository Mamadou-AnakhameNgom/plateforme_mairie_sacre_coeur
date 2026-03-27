<?php
include('config.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = ""; 

if (isset($_POST['valider_demande'])) {
    $user_id = $_SESSION['user_id'];
    
    $nom = mysqli_real_escape_string($_connect, $_POST['nom_complet']);
    $date_n = $_POST['date_naissance'];
    $lieu = mysqli_real_escape_string($_connect, $_POST['lieu_naissance']);
    $registre = mysqli_real_escape_string($_connect, $_POST['num_registre']);
    $mode = mysqli_real_escape_string($_connect, $_POST['mode_reception']);
    $contact = mysqli_real_escape_string($_connect, $_POST['contact_info']);

    $sql_verif = "SELECT * FROM declarations WHERE num_registre = '$registre'";
    $resultat_verif = mysqli_query($_connect, $sql_verif);

    if (mysqli_num_rows($resultat_verif) > 0) {
    
        $sql = "INSERT INTO demandes (id_utilisateur, nom_extrait, date_naiss, lieu_naiss, num_registre, mode_reception, contact_reception) 
                VALUES ('$user_id', '$nom', '$date_n', '$lieu', '$registre', '$mode', '$contact')";

        if (mysqli_query($_connect, $sql)) {
            $message = "<div class='alert alert-success shadow'>✅ Demande enregistrée ! L'agent municipal de Sacré-Cœur va traiter votre dossier car l'enfant est bien inscrit dans nos registres.</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Erreur SQL : " . mysqli_error($_connect) . "</div>";
        }
    } else {
        $message = "
        <div class='alert alert-warning shadow-sm'>
            <i class='bi bi-exclamation-triangle-fill'></i> <strong>Attention :</strong> Impossible de valider cette demande. 
            Le numéro de registre <strong>$registre</strong> n'existe pas dans la base de données de la Mairie. 
            Veuillez effectuer la déclaration de naissance au préalable.
        </div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande d'Extrait - Sacré-Cœur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #3c7ee2; }
        .card-demande { border-radius: 15px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .header-custom { background: white; border-bottom: 4px solid #00853F; }
        .btn-mode { border: 2px solid #dee2e6; border-radius: 10px; padding: 20px; cursor: pointer; transition: 0.3s; width: 100%; background: white; display: block; }
        .btn-mode:hover { border-color: #1B305E; background-color: #f8f9fa; }
        .required { color: red; }
        
    
        .form-check-input:checked + .btn-mode-email { border-color: #1B305E; background-color: #eef2ff; border-width: 3px; }
        .form-check-input:checked + .btn-mode-wa { border-color: #25D366; background-color: #eafff0; border-width: 3px; }
        
        .btn-valider { background-color: #D4AF37; color: black; font-weight: bold; border: none; padding: 12px; transition: 0.3s; }
        .btn-valider:hover { background-color: #B8962E; transform: scale(1.02); }
        footer { background-color: #1B305E; color: white; padding: 30px 0; font-size: 0.9rem; }
    </style>
</head>
<body>

    <header class="header-custom py-2 mb-4 shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center text-decoration-none">
                <img src="image/logomairie.jpg" alt="Logo" style="width: 50px;" class="me-2" onerror="this.src='https://via.placeholder.com/50'">
                <div>
                    <h6 class="mb-0 fw-bold text-dark text-uppercase small">Mairie de</h6>
                    <h5 class="mb-0 fw-bold text-dark">Sacré Cœur</h5>
                </div>
            </div>
            <a href="admin_dashbord.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-person-badge"></i> Espace Admin</a>
        </div>
    </header>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="card card-demande p-4">
                    <h3 class="text-center fw-bold mb-4 text-primary">DEMANDE D'EXTRAIT</h3>
                    
                    <?php echo $message; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Nom Complet de l'Enfant :<span class="required">*</span></label>
                            <input type="text" name="nom_complet" class="form-control" placeholder="Prénom(s) et NOM" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Date de Naissance :<span class="required">*</span></label>
                                <input type="date" name="date_naissance" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-danger">N° de Registre (Obligatoire) :<span class="required">*</span></label>
                                <input type="text" name="num_registre" class="form-control border-danger" placeholder="Ex: 125/2026" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Lieu de Naissance :<span class="required">*</span></label>
                            <input type="text" name="lieu_naissance" class="form-control" placeholder="Ex: Dakar" required>
                        </div>

                        <label class="form-label fw-bold mt-2 small text-uppercase">Mode de Réception Numérique</label>
                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <input type="radio" class="form-check-input d-none" name="mode_reception" id="email_opt" value="Email" checked>
                                <label for="email_opt" class="btn-mode btn-mode-email text-center">
                                    <i class="bi bi-envelope-at fs-2 text-primary"></i><br>
                                    <span class="small fw-bold">PAR EMAIL</span>
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="form-check-input d-none" name="mode_reception" id="wa_opt" value="WhatsApp">
                                <label for="wa_opt" class="btn-mode btn-mode-wa text-center">
                                    <i class="bi bi-whatsapp fs-2 text-success"></i><br>
                                    <span class="small fw-bold">WHATSAPP</span>
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Vos coordonnées (Email ou Téléphone) :</label>
                            <input type="text" name="contact_info" class="form-control" placeholder="Ex: 771234567 ou email@gmail.com" required>
                        </div>

                        <p class="text-center x-small text-muted mb-4" style="font-size: 0.8rem;">
                            <i class="bi bi-shield-lock"></i> Vos données sont protégées par le service d'état civil.
                        </p>
                        
                        <button type="submit" name="valider_demande" class="btn btn-valider w-100 rounded-pill shadow">
                            ENVOYER LA DEMANDE <i class="bi bi-send-fill ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4 mb-3 mb-md-0">
                    <h6 class="text-uppercase fw-bold">Mairie de Sacré Cœur</h6>
                    <p class="mb-0 opacity-75">Service de digitalisation de l'état civil.</p>
                </div>
                <div class="col-md-4 text-center mb-3 mb-md-0">
                    <div class="d-flex justify-content-center gap-3 fs-4">
                        <i class="bi bi-facebook"></i>
                        <i class="bi bi-twitter"></i>
                        <i class="bi bi-globe"></i>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <small>2026 - Projet ANAKHAME NGOM</small>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>