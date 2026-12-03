

<?php


/**
 * récupération de la liste projets
 * @return array
 */
function get_projets(){
$fichier=__DIR__."/data/projets.json";
 
if(!file_exists($fichier))
    return [];

$centenu_json=file_get_contents($fichier);
$projets=json_decode($centenu_json);

return is_array($projets)? $projets : [];


}