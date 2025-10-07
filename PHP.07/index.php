<?php

$password = readline("Inserire password: \n");

// 1° Controllo su utilizzo di almeno 8 caratteri

function controlloLunghezza($string){
    if(strlen($string) >= 8){
        return true;
    };
    echo "La password deve essere lunga almeno 8 digit! \n";
    return false;
};

$primocheck = controlloLunghezza($password);
var_dump($primocheck);



// 2° Controllo su inserimento di almeno 1 lettera maiuscola

function controlloUnaMaiuscola ($string){
    for($i=0; $i<strlen($string); $i++){
        if(ctype_upper($string[$i])){
            return true;
        };
    };
    echo "Inserire almento una lettera maiuscola nella password! \n";
    return false;
};

$secondocheck = controlloUnaMaiuscola($password);
var_dump($secondocheck);



// 3° Controllo su inserimento un carattere numerico

function controlloNumero($string){
    for($i=0; $i<strlen($string); $i++){
        if(is_numeric($string[$i])){
            return true;
        };
    };
    echo "Inserire almeno un numero nella password! \n";
    return false;
};

$terzocheck = controlloNumero($password);
var_dump($terzocheck);


// 4° Controllo su inserimento di almeno un carattere speciale

function controlloCarattereSpeciale($string){
    $caratterispeciali = ['!', '@', '?', '$', '*', '/', '%'];
    for($i=0; $i<strlen($string); $i++){
        if(in_array($string[$i], $caratterispeciali)){
            return true;
        };
    };
    echo "Inserire almeno un carattere speciale nella password \n";
    return false;
};

$quartocheck = controlloCarattereSpeciale($password);
var_dump($quartocheck);


// Controlli generali globali

function verificaPwd($string){
    $primocheck = controlloLunghezza($string);
    $secondocheck = controlloUnaMaiuscola($string);
    $terzocheck = controlloNumero($string);
    $quartocheck = controlloCarattereSpeciale($string);
    
    if($primocheck && $secondocheck && $terzocheck && $quartocheck === true){
        echo "Password corretta! \n";
    };
    return $primocheck && $secondocheck && $terzocheck && $quartocheck;
};




do{
    $password = readline("Scrivi qui la tua pwd. \n");
}while(!verificaPwd(($password)));