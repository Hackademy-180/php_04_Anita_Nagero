<?php


//ALTRO METODO CON IL CONFRONTO- uso foreach


// Array semplice con i dati
$utenti = [
    ["Davide", "Cariola", "NB"],
    ["Maik", "Daboe", "M"],
    ["Lucia", "Scazzatelli", "F"]
];

// Ciclo foreach per scorrere l'array
foreach ($utenti as $persona) {
    
    $nome = $persona[0];
    $cognome = $persona[1];
    $genere = $persona[2];

    //  Switch per gestire il genere
    switch ($genere) {
        case "M":
            echo "Buongiorno Sig.re " . $nome . " " . $cognome . " " . "\n";
            break;

        case "F":
            echo "Buongiorno Sig.ra " . $nome . " " . $cognome . " " . "\n";
            break;

        default:
            // Il caso NB o altro va nel default
            echo "Buongiorno " . $cognome . " " . "\n";
            break;
    }
}

echo "Saluti senza array impostato. Identifico,(M-F) \n\n";




//OPPURE USO ciclo for

$users = [ ["Davide", "Cariola", "NB"],
    ["Maik", "Daboe", "M"],
    ["Lucia", "Scazzatelli", "F"]

];

for ($i=0; $i < count($users); $i++) {
    $person=$users[$i];
    switch($person[2]){
    case "M": echo "Buongiorno Sig.re " . $person[0] . " " . $person[1] . " \n"; break;
    case "F": echo "Buongiorno Sig.ra " . $person[0] . " " . $person[1] . " \n"; break;
    default: echo "Buongiorno " . $person[1] . "\n"; break;
}

}


//METODO + "Matematico"
//DO WHILE

$users=[

    ['name' => 'name', 'surname' => 'Cariola', 'gender' => 'NB'],
    ['name' => 'Lucia', 'surname' => 'Stigliano', 'gender' => 'F'],
    ['name' => 'Maik', 'surname' => 'Daboe', 'gender' => 'M'] 
]; 



$i = 0; 
 $totalP = count($users) - 1;


do{
    while($i <= $totalP) {
        $personAa = $users[$i];
        if($personAa['gender'] == 'M'){

        echo "Buongiorno Sig. " . $personAa['name'] . " " .$personAa['surname'] . "\n";
        }else if($personAa['gender'] == 'F'){

        echo "Buongiorno Sig.ra " . $personAa['name'] . " " . $personAa['surname'] . "\n";
        }else{
            echo "Buongiorno Gentil' " . $personAa['surname'] . "\n";
        }
$i++;
    }

}while($i < $totalP);

//TUTTI

// $users=[

//     ['name' => 'name', 'surname' => 'Cariola', 'gender' => 'NB'],
//     ['name' => 'Lucia', 'surname' => 'Stigliano', 'gender' => 'F'],
//     ['name' => 'Maik', 'surname' => 'Daboe', 'gender' => 'M'] 
// ]; 


// for($i = 0 ; $i < count($users); $i++){

// $costante_NB= "";
//     if($users[$i]['gender'] == 'M'){
//         $costante_NB = "Sig. ";

//     }else if($users[$i]['gender'] == 'F'){
    
//         $costante_NB = "Sig.ra ";

    

//     }else{

//     $costante_NB = "";
//     }
//     echo "Buongiorno "  . $costante_NB.$users[$i]['name'] . " " . $users[$i]['surname'] . "\n";

// }






//STESSO METODO + BREVE CON SOLO IF ELSE; 

// $users=[

//     ['name' => 'name', 'surname' => 'Cariola', 'gender' => 'NB'],
//     ['name' => 'Lucia', 'surname' => 'Stigliano', 'gender' => 'F'],
//     ['name' => 'Maik', 'surname' => 'Daboe', 'gender' => 'M'] 
// ]; 


// for($i = 0 ; $i < count($users); $i++){

//     $titolo = "";
//     $nome = $users[$i]['name'];
//     $cognome = $users[$i]['surname'];
//  if($users[$i]['gender'] == 'M'){
//         $titolo = "Sig. ";
//     } else if($users[$i]['gender'] == 'F'){
//         $titolo = "Sig.ra ";
//     } else if($users[$i]['gender'] == 'NB'){
        
//         $nome = ""; 
//     }

//      echo "Buongiorno " . $titolo . $nome . " " . $cognome . "\n";
// }