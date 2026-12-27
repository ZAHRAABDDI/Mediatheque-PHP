<?php

function getOuvrages(PDO $pdo, string $search = "")
{
    $sql = "

SELECT 
    ouvrages.*,
    GROUP_CONCAT(categories.libelle SEPARATOR ', ') AS categories
FROM ouvrages
LEFT JOIN ouvrage_categorie
    ON ouvrages.id_ouvrage = ouvrage_categorie.id_ouvrage
LEFT JOIN categories
    ON ouvrage_categorie.id_categorie = categories.id_categorie
    WHERE ouvrages.titre like :titre 
    OR ouvrages.auteur LIKE :auteur
GROUP BY ouvrages.id_ouvrage";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'titre' =>'%'.$search .'%',
        'auteur' => '%'. $search .'%'
        
        ]);
    return $stmt->fetchAll();
}
