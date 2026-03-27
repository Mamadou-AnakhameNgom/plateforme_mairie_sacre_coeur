<?php
error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', 1);

include('config.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_connecte'])) {
    die("Accès refusé. Veuillez vous connecter.");
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Erreur : Aucun ID de demande spécifié.");
}

$id = mysqli_real_escape_string($_connect, $_GET['id']);

if (!file_exists('fpdf/fpdf.php')) {
    die("Erreur : Le dossier 'fpdf' est introuvable. Téléchargez-le sur fpdf.org");
}
require('fpdf/fpdf.php'); 

$sql = "SELECT * FROM demandes WHERE id = '$id'";
$res = mysqli_query($_connect, $sql);
$data = mysqli_fetch_assoc($res);

if($data){
    try {
        $pdf = new FPDF();
        $pdf->AddPage();
        
        $pdf->Image('image/logomairie.jpg', 10, 10, 25);
        $pdf->SetXY(40, 10);
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(0, 10, mb_convert_encoding("RÉPUBLIQUE DU SÉNÉGAL", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
        $pdf->Cell(0, 10, mb_convert_encoding("COMMUNE DE SACRÉ-COEUR", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
        $pdf->Ln(10);
        
        $pdf->SetFont('Arial','B',14);
        $pdf->Cell(0, 10, "EXTRAIT DE NAISSANCE OFFICIEL", 1, 1, 'C');
        $pdf->Ln(10);
        
        $pdf->SetFont('Arial','',12);
        $pdf->Cell(0, 10, "Prenom et Nom : " . mb_convert_encoding($data['nom_extrait'], 'ISO-8859-1', 'UTF-8'), 0, 1);
        $pdf->Cell(0, 10, "Date de Naissance : " . $data['date_naiss'], 0, 1);
        $pdf->Cell(0, 10, "Lieu de Naissance : " . mb_convert_encoding($data['lieu_naiss'], 'ISO-8859-1', 'UTF-8'), 0, 1);
        $pdf->Cell(0, 10, "Registre N : " . $data['num_registre'], 0, 1);
        $pdf->Ln(10);
        $pdf->Cell(0, 10, mb_convert_encoding("Fait à Sacré-Coeur, le ", 'ISO-8859-1', 'UTF-8') . date('d/m/Y'), 0, 1, 'R');

        $contenu_pdf = $pdf->Output('S');
        $nom_dossier = "extraits";
        if (!is_dir($nom_dossier)) { mkdir($nom_dossier, 0777, true); }
        
        $chemin_final = $nom_dossier . "/extrait_" . $id . ".pdf";

        $fichier_pdf = fopen($chemin_final, "wb");
        if ($fichier_pdf) {
            fwrite($fichier_pdf, $contenu_pdf);
            fclose($fichier_pdf);
        }

        $mode = $data['mode_reception'];
        $contact = $data['contact_reception'];
        mysqli_query($_connect, "UPDATE demandes SET statut='Envoyé' WHERE id='$id'");

        $log_file = fopen("activite_admin.txt", "a+");
        if ($log_file) {
            fputs($log_file, "[" . date("Y-m-d H:i:s") . "] ID #$id généré pour $contact\n");
            fclose($log_file);
        }

        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
            <title>Mairie - Succès</title>
        </head>
        <body class="bg-light text-center" style="padding: 50px;">
            <div class="container card p-5 shadow-sm" style="max-width: 600px;">
                <h2 class="text-success"><i class="bi bi-check-circle-fill"></i> Opération Réussie !</h2>
                <p class="lead">L'extrait de <strong><?php echo $data['nom_extrait']; ?></strong> est prêt.</p>
                
                <div class="alert alert-info">Document enregistré et envoyé par <?php echo $mode; ?>.</div>

                <a href="<?php echo $chemin_final; ?>" target="_blank" class="btn btn-dark btn-lg mb-3 w-100 shadow-sm">
                    <i class="bi bi-file-pdf"></i> 1. VOIR LE PDF GÉNÉRÉ
                </a>

                <?php 
                $num = str_replace(' ', '', $contact);
                if(strlen($num) == 9) $num = "221".$num;
                $msg = urlencode("Bonjour, votre extrait de naissance est disponible à la Mairie de Sacré-Cœur.");
                ?>

                <a href="https://wa.me/<?php echo $num; ?>?text=<?php echo $msg; ?>" target="_blank" class="btn btn-success btn-lg mb-4 w-100 shadow-sm">
                    <i class="bi bi-whatsapp"></i> 2. ENVOYER VIA WHATSAPP
                </a>
                <a href="mailto:<?php echo $contact; ?>?subject=Votre Extrait de Naissance&body=<?php echo $msg; ?>" class="btn btn-primary btn-lg w-100 shadow-sm">
                    <i class="bi bi-envelope-fill"></i> 3. ENVOYER PAR EMAIL

                <hr>
                <a href="admin_dashbord.php" class="btn btn-link text-secondary"><i class="bi bi-arrow-left"></i> Retour au Dashboard</a>
            </div>
        </body>
        </html>
        <?php
    } catch (Exception $e) { die("Erreur : " . $e->getMessage()); }
} else { echo "Demande introuvable."; }
?>