<?php declare(strict_types=1);
class A{ public float|string $fs="5"; public string $s="s"; public mixed $m=1; }
$o=new A; $q=new A; $q->s=&$o->fs;
try{ $o->fs=5; echo "no error\n"; }catch(TypeError $e){ echo $e->getMessage(),"\n"; }
var_dump($q->s);
try{ $o->fs++; echo "no error\n"; }catch(TypeError $e){ echo $e->getMessage(),"\n"; }
var_dump($q->s);
$o=new A; $q=new A; $q->m=&$o->fs;
try{ $o->fs++; echo "no error\n"; }catch(TypeError $e){ echo $e->getMessage(),"\n"; }
var_dump($o->fs);
