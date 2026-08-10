<?php
    require_once PATHBASE."/app/core/database.php";



  

function getAllVente():array{
    $pdo=connexionDB();
    $sql="SELECT v.id,CONCAT('#CMD-',v.id) AS ref, v.montantTotal,v.montantverser,
            c.nom,c.prenom,c.telephone,p.nomMode
            FROM ventes v 
            INNER JOIN clients c ON c.id=v.client_id
            INNER JOIN paiementMode p ON p.id=v.paiementMode_id
            ORDER BY ref DESC";
    
    $ventes = query($pdo,$sql,false);


    $sql1="SELECT  p.libelle,l.quantiteVente,l.prixVente,(l.quantiteVente * l.prixVente) AS sousTotal
    FROM produits p
    INNER JOIN ligneVente l ON l.produit_id=p.id 
    WHERE l.vente_id=:idvente"
    ;

    // var_dump($ventes);
    // die;
    foreach ($ventes as &$vente ) {
      
        $vente['lignes']=executeQuery( $pdo, $sql1,['idvente'=>$vente['id']],false);
   
    }

    // var_dump($ventes);
    // die;
    
   
    $pdo=null;

    return $ventes;
}