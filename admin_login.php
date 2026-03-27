 <?php 
   include('config.php');
session_start(); 

if (isset($_POST['connexion_admin'])) {
    $login = mysqli_real_escape_string($_connect, $_POST['username']);
    $pass = $_POST['password'];

    
    if ($login == "admin" && $pass == "admin123") {
        $_SESSION['admin_connecte'] = true;
        header('location: admin_dashbord.php');
        exit();
    } else {
        $erreur = "Identifiants incorrects.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Administration - Sacré-Cœur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #5484ec; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { background: white; padding: 40px; border-radius: 15px; width: 100%; max-width: 400px; }
    </style>
</head>
<body>
    <div class="login-card shadow-lg text-center">
        <img src="image/logomairie.jpg" alt="Logo" style="width: 70px;">
        <h3 class="fw-bold my-4">ESPACE AGENT MAIRIE</h3>
        
        <?php if(isset($erreur)) echo "<div class='alert alert-danger'>$erreur</div>"; ?>

        <form method="POST">
            <div class="mb-3">
              Login:  <input type="text" name="username" class="form-control" placeholder="admin" required>
            </div>
            <div class="mb-4">
              Mot de Passe:  <input type="password" name="password" class="form-control" placeholder="admin123" required>
            </div>
            <input type="submit" name="connexion_admin" class="btn btn-primary w-100 py-2" value="SE CONNECTER">
        </form>
        <a href="index.php" class="d-block mt-3 text-muted small">Retour au site public</a>
    </div>
   

</body>
</html>