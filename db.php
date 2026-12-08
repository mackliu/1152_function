<?php 
$pdo=db_connect('money');


//$rows=all('poll_options');
//dd($rows);
$rows=all("transactions",['type'=>'income','account'=>4]," ORDER BY `amount` DESC");
dd($rows);

function db_connect($dbname){
    return new PDO("mysql:host=localhost;charset=utf8;dbname=$dbname",'root');
}

//從指定的單一資料表中,依條件組合SQL語法字串,撈取多筆資料

function all($table,$where,$arg){
    global $pdo;
    $sql="SELECT * FROM $table ";

    if(is_array($where)){
        foreach($where as $key => $value){
               $tmp[]="`$key`='$value'";
        }
        $sql .= " WHERE " . join(" AND ",$tmp);

    }else{
        //假設where 不是陣列,那就必然是字串
        $sql .= $where;
    }
        
    if(isset($arg)){
        $sql .= $arg;
    }
     echo $sql;
     return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}


//從指定的單一資料表中,依條件組合SQL語法字串,撈取單筆資料
function find(){


   // return $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
}

//從指定的單一資料表中,依條件組合SQL語法字串,更新單筆資料
//從指定的單一資料表中,依條件組合SQL語法字串,更新多筆資料


//從指定的單一資料表中,依條件組合SQL語法字串,刪除單筆資料
//從指定的單一資料表中,依條件組合SQL語法字串,刪除多筆資料


//從指定的單一資料表中,依SQL語法字串進行資料表存取


function dd($array){
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}
?>