<?php
$texto ="Hola munndo Lorem ipsum dolor sit amet consectetur, adipisicing elit. Tempore ea quaerat fugit modi nam, vero reiciendis quas, laboriosam porro corrupti repellendus nemo doloremque accusamus voluptate praesentium a voluptatem voluptatum? Pariatur?";
$max = 100;
$cont = 0;
$acumu = "";
foreach (str_split($texto) as $i) {
    $cont = $cont + 1;

    if($cont <= 100){
        $acumu = $acumu ."". $i;
    }else{
        $acumu = $acumu . " ...";
        break;
    }
}
echo $acumu;