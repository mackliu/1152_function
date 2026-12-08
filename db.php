<?php 
$pdo=db_connect('money');


//$rows=all('poll_options');
//dd($rows);
//$rows3=all("transactions",['type'=>'income','account'=>4]," ORDER BY amount desc");
//$rows2=all("transactions",['type'=>'income','account'=>4]);
//$rows=all("transactions");
//dd($rows3);

//$row=find('transactions',['title'=>'朋友聚餐']);
//dd($row);
//del('transactions',['type'=>'transfer']);

/* $data=['txn_at'=>'2026-12-08 15:11:00',
'type'=>'expense',
'amount'=>'560',
'account'=>'悠遊卡',
'to_account'=>'',
'category'=>'4',
'store'=>'11',
'title'=>'隨便買買',
'note'=>'亂測']; */

/* insert('transactions',$data); */

$rows=q("SELECT `id`,`type`,`amount`,`title` FROM `transactions` WHERE `amount` > 500");
dd($rows);

function db_connect($dbname){
    return new PDO("mysql:host=localhost;charset=utf8;dbname=$dbname",'root');
}

//從指定的單一資料表中,依條件組合SQL語法字串,撈取多筆資料

/* function all($table,$where="",$arg=""){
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
} */


function all($table,...$arg){
    global $pdo;
    $sql="SELECT * FROM $table ";
    if(isset($arg[0])){
        if(is_array($arg[0])){
            foreach($arg[0] as $key => $value){
                   $tmp[]="`$key`='$value'";
            }
            $sql .= " WHERE " . join(" AND ",$tmp);
    
        }else{
            //假設where 不是陣列,那就必然是字串
            $sql .= $arg[0];
        }
    }
        
    if(isset($arg[1])){
        $sql .= $arg[1];
    }
     //echo $sql;
     return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}


//從指定的單一資料表中,依條件組合SQL語法字串,撈取單筆資料
function find($table,...$arg){
    global $pdo;
    $sql="SELECT * FROM $table ";
    if(isset($arg[0])){
        if(is_array($arg[0])){
            foreach($arg[0] as $key => $value){
                   $tmp[]="`$key`='$value'";
            }
            $sql .= " WHERE " . join(" AND ",$tmp);
    
        }else{
            //假設where 不是陣列,那就必然是字串
            $sql .= " WHERE `id`='$arg[0]'";
        }
    }
        
    if(isset($arg[1])){
        $sql .= $arg[1];
    }

    echo $sql;
   return $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
}

//從指定的單一資料表中,依條件組合SQL語法字串,更新單筆資料
//從指定的單一資料表中,依條件組合SQL語法字串,更新多筆資料
function update($table,...$arg){
    global $pdo;
    $sql="UPDATE $table SET ";
    if(is_array($arg[0])){
        $id=$arg[0]['id'];
        unset($arg[0]['id']);
        foreach($arg[0] as $key => $value){
            $tmp[]="`$key` = '$value'";
        }
        $sql .= join(", ",$tmp);
    }

    $sql .= " WHERE `id`='$id'";
    //echo $sql;

    return $pdo->exec($sql);
}

//從指定的單一資料表中,依條件組合SQL語法字串,刪除單筆資料
//從指定的單一資料表中,依條件組合SQL語法字串,刪除多筆資料
function del($table,...$arg){
    global $pdo;
    $sql="DELETE FROM $table ";
    if(isset($arg[0])){
        if(is_array($arg[0])){
            foreach($arg[0] as $key => $value){
                   $tmp[]="`$key`='$value'";
            }
            $sql .= " WHERE " . join(" AND ",$tmp);
    
        }else{
            //假設where 不是陣列,那就必然是字串
            $sql .= " WHERE `id`='$arg[0]'";
        }
    }
    echo $sql;
   return $pdo->exec($sql);
}





//向指定的單一資料表，新增資料
function insert($table,$array){
    global $pdo;
    $sql="INSERT INTO $table ";
    $cols=array_keys($array);
    $sql.="(`".join("`, `",$cols)."`)";
    $sql.=" VALUES('".join("', '",$array)."') ";
    echo $sql;
    $pdo->exec($sql);
}




//從指定的單一資料表中,依SQL語法字串進行資料表存取
function q($sql){
    global $pdo;

    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}




function dd($array){
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}
?>