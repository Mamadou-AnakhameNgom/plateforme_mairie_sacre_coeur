<?php
include('config.php');
session_start();

if(isset($_POST['ok'])){
    $n = mysqli_real_escape_string($_connect, $_POST['nom']); 
    $e = mysqli_real_escape_string($_connect, $_POST['email']);
    $p = mysqli_real_escape_string($_connect, $_POST['pass']);

    $sql = "INSERT INTO utilisateurs (nom, email, password) VALUES ('$n', '$e', '$p')";
    
    if(mysqli_query($_connect, $sql)) { 
        header('Location: login.php');
        exit();
    } else { 
        $erreur = "Erreur lors de l'inscription."; 
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Mairie de Sacré-Cœur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #003366 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .btn-dark-blue {
            background-color: #002244;
            border: none;
            color: white;
            transition: 0.3s;
        }
        .btn-dark-blue:hover {
            background-color: #001122;
            color: white;
            transform: translateY(-2px);
        }
        .register-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card p-4 register-card">
                
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Inscription</h2>
                    <p class="text-muted small">Créez votre compte citoyen</p>
                </div>

                <?php if(isset($erreur)): ?>
                    <div class="alert alert-danger py-2 small text-center"><?php echo $erreur; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nom complet</label>
                        <input type="text" name="nom" class="form-control" placeholder="Ex: Mamadou Ngom" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="exemple@mail.com" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Mot de passe</label>
                        <input type="password" name="pass" class="form-control" placeholder="Minimum 6 caractères" required>
                    </div>
                    
                    <button type="submit" name="ok" class="btn btn-dark-blue w-100 py-2 shadow-sm fw-bold text-uppercase">
                        Créer mon compte
                    </button>
                </form>

                <div class="mt-4 text-center">
                    <p class="small mb-0">Déjà inscrit ? <a href="login.php" class="text-decoration-none fw-bold">Se connecter</a></p>
                    <a href="index.php" class="text-muted small text-decoration-none mt-2 d-inline-block">← Retour à l'accueil</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>