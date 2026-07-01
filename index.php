<?php

//1 - finction qui init un tableau de 3 employes dont deux chef
function initTableauEmployes():array{
    return [
        0 => [
            'nom' => 'Faye',
            'prenom' => 'Modou',
            'matricule' => '123',
            'departement' => ['code' => 'AAA', 'nom' => 'tech'],
            'subordonnes' => [1,2]
        ],
        1 => [
            'nom' => 'Timera',
            'prenom' => 'Adama',
            'matricule' => '456',
            'departement' => ['code' => 'BBB', 'nom' => 'reseau'],
            'subordonnes' => [2]
        ],
        2 => [
            'nom' => 'Dia',
            'prenom' => 'Bientou',
            'matricule' => '789',
            'departement' => ['code' => 'CCC', 'nom' => 'finance'],
            'subordonnes' => []
        ]
    ];
}
$employes = initTableauEmployes();

// recuperer la liste des dep sans doublons

function estPresent(array $tableau,string $element):bool{
    foreach ($tableau as $dep) {
        if($dep['nom'] === $element)
            {
                return true;
            }
    }
    return false;
}

function ajouteDepartement(array &$tableau, array $dep):void{
    array_push($tableau,$dep);
}

function listeDepartement($employes):array{
    $departements = [];
    foreach ($employes as $employe) {
        if (!estPresent($departements,$employe['departement']['nom'])) {
            ajouteDepartement($departements,$employe['departement']);
        }
    }
    return $departements;
}

$de = listeDepartement($employes);
print_r($de);