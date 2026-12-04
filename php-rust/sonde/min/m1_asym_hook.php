<?php
declare(strict_types=1);
class H1{public private(set) float|string $z="z"{set{$this->z=$value;}}}
$o=new H1;
try{$o->z=5;echo "no error\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
var_dump($o->z);
try{$o->z="s";echo "no error\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
var_dump($o->z);
