<?php 

/* function add($a,$b){
   //$ans=$a+$b;
   //echo $ans;

   return $a+$b;

} */
function add(...$arg){
   //$ans=$a+$b;
   //echo $ans;'
   $sum=0;
    foreach($arg as $value){
        $sum += $value;
    }

   return $sum;

}
function stars($shape="正三角形",$size){
    switch($shape){
        case 1:  //正三角形
        case "正三角形":
            for($i=0;$i<$size;$i++){
            for($j=0;$j<$size-1-$i;$j++){
                echo "&nbsp;";
            }
            for($k=0;$k<2*$i+1;$k++){
                echo "*";
            }
           echo "<br>";
            }
        break;
        case 2: //直角三角形
        case "直角三角形":
            for($i=0;$i<$size;$i++){
             for($j=0;$j<=$i;$j++){
                 echo "*";
             }
             echo "<br>";
            }
        break;
    }

}



function dd($array){
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}