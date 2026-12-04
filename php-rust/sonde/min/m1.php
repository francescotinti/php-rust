<?php declare(strict_types=1);
class A{public int $i=1; public int|float $if=1; public mixed $m=1; public float|string $fs="s";}
function fs(float|string &$x){} function fl(float &$x){}
$o=new A; try{fs($o->if);echo "ok\n";}catch(TypeError $e){echo "TE\n";} var_dump($o->if);
$o=new A; try{fs($o->m);echo "ok\n";}catch(TypeError $e){echo "TE\n";} var_dump($o->m);
$o=new A;$q=new A; try{$q->fs=&$o->if;echo "ok\n";}catch(TypeError $e){echo "TE\n";} var_dump($q->fs,$o->if);
$o=new A;$q=new A; try{$r=&$o->if;$q->fs=&$r;$r=5;echo "ok\n";}catch(TypeError $e){echo "TE\n";} var_dump($q->fs);
$o=new A;$q=new A;$x=1;$o->i=&$x;$o->i=&$q->i; try{fl($x);echo "ok\n";}catch(TypeError $e){echo "TE\n";} var_dump($x);
