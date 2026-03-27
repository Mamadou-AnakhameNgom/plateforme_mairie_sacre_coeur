<?php
include('config.php');
session_start();

if (!isset($_SESSION['admin_connecte'])) {
    header('location: admin_login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Mairie de Sacré-Cœur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; padding-bottom: 50px; }
        .navbar { background-color: #002244 !important; margin-bottom: 30px; }
        .table-container { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); margin-bottom: 40px; }
        h2 { font-weight: 700; text-transform: uppercase; font-size: 1.4rem; margin-bottom: 15px; padding-left: 10px; }
        .title-extraits { border-left: 5px solid #198754; color: #198754; }
        .title-naissances { border-left: 5px solid #0d6efd; color: #0d6efd; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark shadow">
    <div class="container">
        <span class="navbar-brand">🏛️ ADMINISTRATION - SACRÉ-CŒUR</span>
        <a href="admin_logout.php" class="btn btn-outline-danger btn-sm">Déconnexion</a>
    </div>
</nav>

<div class="container">

    <section>
        <h2 class="title-extraits"><i class="bi bi-file-earmark-text me-2"></i> Demandes d'Extraits</h2>
        <div class="table-container">
            <table class="table table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th>Demandeur</th>
                        <th>Nom Extrait</th>
                        <th>N° Registre</th>
                        <th>Contact / Mode</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q_ext = "SELECT u.nom as citoyen, d.* FROM demandes d 
                              JOIN utilisateurs u ON d.id_utilisateur = u.id 
                              ORDER BY d.date_demande DESC";
                    $r_ext = mysqli_query($_connect, $q_ext);

                    if(mysqli_num_rows($r_ext) > 0) {
                        while($row = mysqli_fetch_assoc($r_ext)) {
                            $registre = !empty($row['num_registre']) ? $row['num_registre'] : '<span class="text-danger">Inconnu</span>';
                            echo "<tr>
                                    <td><strong>{$row['citoyen']}</strong></td>
                                    <td>{$row['nom_extrait']}</td>
                                    <td>$registre</td>
                                    <td><span class='badge bg-light text-dark border'>{$row['mode_reception']}</span><br><small>{$row['contact_reception']}</small></td>
                                    <td><a href='generer.php?id={$row['id']}' class='btn btn-success btn-sm'><i class='bi bi-file-pdf'></i> PDF</a></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-muted py-3'>Aucune demande d'extrait trouvée.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </section>

    <section>
        <h2 class="title-naissances"><i class="bi bi-baby me-2"></i> Nouvelles Déclarations</h2>
        <div class="table-container">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Parent</th>
                        <th>Enfant</th>
                        <th>Date Naissance</th>
                        <th>Sexe</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                   <?php
// On récupère tout de 'declarations' sans faire de jointure compliquée
$q_naiss = "SELECT * FROM declarations ORDER BY id DESC";
$r_naiss = mysqli_query($_connect, $q_naiss);

if(mysqli_num_rows($r_naiss) > 0) {
    while($row = mysqli_fetch_assoc($r_naiss)) {
        // On récupère le nom du père directement dans la ligne de la déclaration
        $parent_nom = !empty($row['nom_pere']) ? strtoupper($row['nom_pere']) : "NON RENSEIGNÉ";
        
        $sexe_badge = ($row['sexe'] == 'M') ? 'bg-info' : 'bg-warning text-dark';
        $sexe_label = ($row['sexe'] == 'M') ? 'Garçon' : 'Fille';

        echo "<tr>
                <td><strong>$parent_nom</strong></td> 
                <td>{$row['prenom_enfant']} ".strtoupper($row['nom_enfant'])."</td>
                <td>".date('d/m/Y', strtotime($row['date_naisssance']))."</td>
                <td><span class='badge $sexe_badge'>$sexe_label</span></td>
                <td><a href='generer_declaration.php?id={$row['id']}' class='btn btn-primary btn-sm'>Traiter</a></td>
              </tr>";
    }
}
?>
                </tbody>
            </table>
        </div>
    </section>

</div>

</body>
</html>