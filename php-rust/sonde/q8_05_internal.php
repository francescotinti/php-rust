<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

class EX extends Exception{public float|string $fs="a"; function setc($v){$this->code=$v;return d($this->code);} function setm($v){$this->message=$v;return d($this->message);} function setl($v){$this->line=$v;return d($this->line);}}
class AO extends ArrayObject{public float|string $fs="a";}
class SO extends SplObjectStorage{public float|string $fs="a";}
class DI extends DateInterval{public float|string $fs="a";}
class DT extends DateTime{public float|string $fs="a";}
class FA extends SplFixedArray{public float|string $fs="a";}
class AI extends ArrayIterator{public float|string $fs="a";}
enum En:int{case A=1; const float|string K=5;}
enum Eu{case A;}
t(function(){$o=new EX("m");$o->fs=5;return d($o->fs);});
t(fn()=>(new EX("m"))->setc(5));
t(function(){try{return (new EX("m"))->setc(1.5);}catch(TypeError $e){return "TE:".$e->getMessage();}});
t(function(){try{return (new EX("m"))->setc("5");}catch(TypeError $e){return "TE:".$e->getMessage();}});
t(function(){try{return (new EX("m"))->setm(5);}catch(TypeError $e){return "TE:".$e->getMessage();}});
t(function(){try{return (new EX("m"))->setl(1.0);}catch(TypeError $e){return "TE:".$e->getMessage();}});
t(function(){$o=new AO([]);$o->fs=5;return d($o->fs,count($o));});
t(function(){$o=new AO([],ArrayObject::ARRAY_AS_PROPS);$o->fs=5;return d($o->fs,count($o));});
t(function(){$o=new AO([],ArrayObject::ARRAY_AS_PROPS);$o->zz=5;return d(count($o),$o['zz']);});
t(function(){$o=new AI([],ArrayIterator::ARRAY_AS_PROPS);$o->fs=5;return d($o->fs,count($o));});
t(function(){$o=new SO;$o->fs=5;return d($o->fs,count($o));});
t(function(){$o=new DI("P1D");$o->fs=5;return d($o->fs,$o->d);});
t(function(){$o=new DT("2020-01-01");$o->fs=5;return d($o->fs);});
t(function(){$o=new FA(2);$o->fs=5;return d($o->fs);});
t(function(){$c=function(){};try{$c->fs=5;}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){$g=(function(){yield 1;})();try{$g->fs=5;}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){$m=new WeakMap;try{$m->fs=5;}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){$e=En::A;try{$e->value=5;}catch(Error $e2){return get_class($e2).":".$e2->getMessage();}return "noerr";});
t(function(){$e=Eu::A;try{$e->fs=5;}catch(Error $e2){return get_class($e2).":".$e2->getMessage();}return "noerr";});
t(function(){$e=En::A;$w=new stdClass;$w->e=$e;try{$w->e->name=5;}catch(Error $e2){return get_class($e2).":".$e2->getMessage();}return "noerr";});
t(fn()=>d(En::K));
t(function(){$o=new stdClass;$o->fs=5;return d($o->fs);});
t(function(){$o=new DI("P1D");try{$o->d=5.0;}catch(Throwable $e){return get_class($e);}return d($o->d);});
t(function(){$o=new class{public float|string $fs="a";};$o->fs=5;return d($o->fs);});
t(function(){$o=new class extends EX{};try{$o->fs=5;}catch(TypeError $e){return "TE";}return d($o->fs);});
