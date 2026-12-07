<?php 
$pdo=db_connect('vote');


$rows=all('poll_options');
dd($rows);


function db_connect($dbname){
    return new PDO("mysql:host=localhost;charset=utf8;dbname=$dbname",'root','');
}


function all($table){
    global $pdo;
    return $pdo->query("SELECT * FROM $table ")->fetchAll(PDO::FETCH_ASSOC);
}
function dd($array){
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}
?>