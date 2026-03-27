<?php
include('config.php');
session_start();

if (!isset($_SESSION['admin_connecte'])) { exit('Accès refusé'); }

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($_connect, $_GET['id']);
    
    $sql = "SELECT * FROM declarations WHERE id = '$id'";
    $res = mysqli_query($_connect, $sql);
    $data = mysqli_fetch_assoc($res);

    if (!$data) { exit('Déclaration introuvable'); }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Extrait de Naissance - <?php echo $data['prenom_enfant']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .certificat { border: none; box-shadow: none; }
        }
        .certificat {
            max-width: 800px;
            margin: 30px auto;
            padding: 50px;
            border: 2px solid #000;
            background: white;
            position: relative;
        }
        .header-rep { text-align: center; font-weight: bold; text-transform: uppercase; }
    </style>
</head>
<body class="bg-secondary">

<div class="container no-print mt-3 text-center">
    <button onclick="window.print()" class="btn btn-light border">
        <i class="bi bi-printer"></i> Imprimer le document
    </button>
</div>

<div class="certificat shadow">
    <div class="header-rep">
        République du Sénégal<br>
        Région de Dakar<br>
        Commune de Sacré-Cœur<br>
        ------------------<br>
        <h2 class="mt-4">EXTRAIT DU REGISTRE DES ACTES DE NAISSANCE</h2>
    </div>

    <div class="content mt-5">
        <p>Le <strong><?php echo date('d/m/Y', strtotime($data['date_naiss_enfant'])); ?></strong></p>
        <p>Est né à <strong>Sacré-Cœur</strong></p>
        <p>Un enfant de sexe <strong><?php echo ($data['sexe'] == 'M' ? 'Masculin' : 'Féminin'); ?></strong></p>
        <p>Prénommé(e) : <span class="fs-4 fw-bold"><?php echo strtoupper($data['prenom_enfant']); ?></span></p>
        <p>Nom : <span class="fs-4 fw-bold"><?php echo strtoupper($data['nom_enfant']); ?></span></p>
        
        <br><br>
        <p class="text-end">Fait à Sacré-Cœur, le <?php echo date('d/m/Y'); ?></p>
        <p class="text-end fw-bold">L'Officier d'État Civil (Cachet et Signature)</p>
    </div>
</div>

</body>
</html>