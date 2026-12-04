<?php
declare(strict_types=1);
class Hf{public float|string $f="f"{set{ $this->f="never"; throw new RuntimeException("no"); }}}
$o=new Hf;$n='f';
try{$o->$n="x";}catch(RuntimeException $e){echo "caught\n";}
try{$o->f=5;echo "no error\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
var_dump($o->f);
try{$o->f="y";echo "no error\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
var_dump($o->f);
