<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

class K{public float|string $b="b"; function __construct(public float|string $a=1, $b=null){if($b!==null)$this->b=$b;} function st(){return d($this->a,$this->b);}
 static function make($v){$o=new static("x");$o->a=$v;return $o;} static function make2($v){return new static($v,$v);}}
class KC extends K{function __construct($v){parent::__construct($v,$v);}}
class KD extends K{public int $own=0; function __construct($v){parent::__construct("z");$this->b=$v;$this->a=$v;}}
class KP{private function __construct(public float|string $a){} static function mk($v){return new self($v);} }
abstract class KA{function __construct(public float|string $a){}}
interface KI{} enum KE{case A;}
class KT{function __construct(public float|string $a){throw new LogicException("ctor");}}
class KDt{function __construct(public float|string $a){} function __destruct(){echo "[d]";}}
t(fn()=>(new K)->st());
t(fn()=>(new K(5,6))->st());
t(fn()=>(new K(b:6))->st());
t(function(){$o=new K("x");$o->__construct(5,6);return $o->st();});
t(fn()=>K::make(5)->st());
t(fn()=>K::make2(5)->st());
t(function(){try{return (new KC(5))->st();}catch(TypeError $e){return "TE";}});
t(function(){try{return (new KD(5))->st();}catch(TypeError $e){return "TE";}});
t(fn()=>KC::make2(5)->st());
t(function(){try{new KP(5);}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){try{new KP("s");}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(fn()=>d(KP::mk(5)->a));
t(function(){try{new KA(5);}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){$c='KI';try{new $c(5);}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){$c='KE';try{new $c(5);}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){try{new KT(5);}catch(Throwable $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){ob_start();$o=new KDt(5);$r=d($o->a);unset($o);return $r.ob_get_clean();});
t(function(){try{new K(5,6,c:7);}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){try{new K(5,a:7);}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){$rc=new ReflectionClass(K::class);$o=$rc->newInstanceWithoutConstructor();$o->a=5;return d($o->a);});
t(function(){$rc=new ReflectionClass(K::class);try{$o=$rc->newInstance(5,6);}catch(TypeError $e){return "TE";}return $o->st();});
t(function(){$rc=new ReflectionClass(K::class);try{$o=$rc->newInstanceArgs(['b'=>6,'a'=>5]);}catch(TypeError $e){return "TE";}return $o->st();});
t(function(){$o=new class(5){function __construct(public float|string|null $a){}};return d($o->a);});
