<?php
declare(strict_types=1);
class Hg{public float|string $f="f"{set{ if($value==="boom"){throw new RuntimeException("no");} $this->f=is_float($value)?$value+0.5:$value."!"; }}}
$o=new Hg;
try{$o->f="boom";}catch(RuntimeException $e){echo "caught\n";}
try{$o->f=5;echo "no error\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
var_dump($o->f);
try{$o->f="s";echo "no error\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
var_dump($o->f);
