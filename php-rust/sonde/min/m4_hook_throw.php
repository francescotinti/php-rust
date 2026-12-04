<?php
declare(strict_types=1);
class Hf{public float|string $f="f"{set{ $this->f="never"; throw new RuntimeException("no"); }}}
function one($v){$o=new Hf;try{$o->f=$v;echo "no error ";}catch(\Throwable $e){echo get_class($e)," ";}var_dump($o->f);}
one("x");
one(5);
one("y");
one(6);
