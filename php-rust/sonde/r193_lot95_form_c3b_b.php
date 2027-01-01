<?php
class T{public int $i=1;} $t=new T;$f=function(&$p){return $p='5';};var_dump($f($t->i));function &rr(){global $t;return $t->i;}$z=&rr();var_dump($z='15');if(($z='0')){echo 'T';}else echo 'F';while(($z='0')!==0){echo 'loop';break;}$u=1;$v=&$u;var_dump($v='5');
