<?php
class T{ public int $i=1; }
$t=new T; $a=[&$t->i];
$a[0].='1'; var_dump($a[0], $t->i);
$a[0]+=1.0; var_dump($a[0], $t->i);
$a[0]++; var_dump($t->i);
$b=['k'=>&$t->i]; $b['k'].='1'; var_dump($t->i); var_dump($b['k'].='2'); var_dump($t->i);
$k=0; $a[$k].='3'; var_dump($t->i);
$c=[[&$t->i]]; $c[0][0].='4'; var_dump($t->i);
try{ $a[0].='x'; }catch(TypeError $e){ echo $e->getMessage(),"\n"; } var_dump($t->i);
$a[0]??='z'; $a[0]*=2; var_dump($t->i); $a[0]/=4; var_dump($t->i);
function f(){ $t=new T; $a=[&$t->i]; $a[0].='1'; $a[0]-='1'; return $t; } var_dump(f());
