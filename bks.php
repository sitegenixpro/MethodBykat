<?php 

echo phpinfo(); exit;

$letters = array('A','B','C','D','E');

$array = array('Amjad','Ameen','Bilal','Basit','Cat','Bora','Careem','Daud','Dawat','Elephant','Era');

foreach($letters as $let){
    echo $let.'<br>';
    foreach($array as $key =>$name){
       if($let == $name[0]){
            echo $name.'<br>';
       }

    }

}

?>