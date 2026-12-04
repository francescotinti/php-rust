<?php
declare(strict_types=1);
class V{public float|string $q="q"; public string $s="s"; public float|string $p="p";}
$o=new V;$b=[&$o->q];try{$b[0]=6;echo "no error\n";}catch(\Throwable $e){echo get_class($e),"\n";}var_dump($o->q);
$o=new V;$o->p=6.0;$a=[$o];try{$a[0]->s=&$a[0]->p;echo "no error\n";}catch(\Throwable $e){echo get_class($e),"\n";}var_dump($o->s);
