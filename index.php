<?php






//STESSO METODO + BREVE CON SOLO IF ELSE; 

$users=[

    ['name' => 'name', 'surname' => 'Cariola', 'gender' => 'NB'],
    ['name' => 'Lucia', 'surname' => 'Stigliano', 'gender' => 'F'],
    ['name' => 'Maik', 'surname' => 'Daboe', 'gender' => 'M'] 
]; 


foreach($users as $user){


 if($users['gender'] == 'M'){
       echo  "Buongiorno Sig. " .  $user['name'] . " " . $user['surname'] . "\n";
    } else if($users['gender'] == 'F'){
       echo  "Buongiorno Sig.ra " . $user['name'] . " " .  $user['surname'] . "\n";
    } else{
        
      
     echo "Buongiorno " .  $user['name'] . " " . $user['surname'] . "\n";
    }

}