<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class S2{public $n=0; function __toString(){ $this->n++; return 'ArrayIterator';}}
spl_autoload_register(function($c){echo "[load $c]";});
t(function(){$s=new S2;try{new ArrayObject([],'x',$s);}catch(Throwable $e){}return $s->n;});
t(function(){$s=new S2;try{new ArrayObject('str',0,$s);}catch(Throwable $e){}return $s->n;});
t(function(){try{new ArrayObject([],[],'LazyX');}catch(Throwable $e){}return 1;});
t(function(){$s=new S2;try{new ArrayObject(5,0,$s);}catch(Throwable $e){}return $s->n;});
