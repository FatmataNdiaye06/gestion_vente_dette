<?php
    
    require_once(PATHBASE."/app/models/VenteModel.php");

function dashboardVente(){

        $ventes=getAllVente();
// var_dump($ventes);
// die;
        renderView('vente.html.php',['ventes'=>$ventes
                                    ]);


}


function renderView(string $file,array $datas){
extract($datas);
require_once(PATHBASE."/app/views/$file");

}