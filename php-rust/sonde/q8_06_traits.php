<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

trait T1{public float|string $tp="t"; private float|string $tq="q"; function tq($v){$this->tq=$v;return d($this->tq);}}
trait T2{public float|string $tp="t";}
trait TS{public static float|string $sp="s";}
class C1{use T1;}
class C2{use T1,T2;}
class C3{use T1; public float|string $tp="t";}
class C4{use TS; public float|string $ip="i";}
interface IP{public float|string $ip{get;}}
class C5 implements IP{public float|string $ip="i";}
interface IPS{public float|string $ip{get;set;}}
class C6 implements IPS{public float|string $ip="i";}
abstract class AB{abstract public float|string $ap{get;} public float|string $np="n";}
class C7 extends AB{public float|string $ap="a";}
class C8{final public float|string $fp="f"; public static float|string $sp="s";}
class C9 extends C1{}
t(function(){$o=new C1;$o->tp=5;return d($o->tp);});
t(fn()=>(new C1)->tq(5));
t(function(){$o=new C1;try{$o->tq=5;}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){$o=new C2;$o->tp=5;return d($o->tp);});
t(function(){$o=new C3;$o->tp=5;return d($o->tp);});
t(function(){$o=new C4;$o->ip=5;return d($o->ip);});
t(function(){$o=new C4;try{$o->sp=5;}catch(Throwable $e){return get_class($e).":".$e->getMessage()."|".d(C4::$sp);}return d(C4::$sp)."|".d(get_object_vars($o));});
t(function(){$o=new C8;try{$o->sp="z";}catch(Throwable $e){return get_class($e).":".$e->getMessage()."|".d(C8::$sp);}return d(C8::$sp)."|".d(get_object_vars($o));});
t(function(){$o=new C8;try{$o->sp=5;}catch(Throwable $e){return get_class($e).":".$e->getMessage()."|".d(C8::$sp);}return d(C8::$sp)."|".d(get_object_vars($o));});
t(function(){$o=new C5;$o->ip=5;return d($o->ip);});
t(function(){$o=new C6;$o->ip=5;return d($o->ip);});
t(function(){$o=new C7;try{$o->ap=5;}catch(TypeError $e){return "TE";}return d($o->ap);});
t(function(){$o=new C7;try{$o->np=5;}catch(TypeError $e){return "TE";}return d($o->np);});
t(function(){$o=new C8;$o->fp=5;return d($o->fp);});
t(function(){$o=new C9;try{$o->tp=5;}catch(TypeError $e){return "TE";}return d($o->tp);});
t(function(){$o=new C9;try{return $o->tq(5);}catch(TypeError $e){return "TE";}});
// trait with hooked property and guards
trait TH{public private(set) float|string $hz="z"{set{$this->hz=$value;}} public float|string $plain="p";}
class C10{use TH;}
t(function(){$o=new C10;try{$o->hz=5;}catch(Error $e){return get_class($e)."|".d($o->hz);}return "noerr|".d($o->hz);});
t(function(){$o=new C10;$o->plain=5;return d($o->plain);});
trait TA{public private(set) float|string $az="z"; public protected(set) float|string $bz="z"; function ina($v){$this->az=$v;return d($this->az);}}
class C11{use TA;} class C12 extends C11{function inb($v){$this->bz=$v;return d($this->bz);} function inac($v){$this->az=$v;return d($this->az);}}
t(function(){$o=new C11;try{$o->az=5;}catch(Error $e){return get_class($e).":".$e->getMessage()."|".d($o->az);}return "noerr|".d($o->az);});
t(function(){$o=new C11;try{$o->bz=5;}catch(Error $e){return get_class($e).":".$e->getMessage()."|".d($o->bz);}return "noerr|".d($o->bz);});
t(fn()=>(new C11)->ina(5));
t(function(){$o=new C12;try{return $o->inb(5);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".d($o->bz);}});
t(function(){$o=new C12;try{return $o->inac(5);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".d($o->az);}});
t(function(){$o=new C12;try{return $o->inac("s");}catch(Error $e){return get_class($e).":".$e->getMessage()."|".d($o->az);}});
t(function(){$o=new C12;try{return $o->inb("s");}catch(Error $e){return get_class($e).":".$e->getMessage()."|".d($o->bz);}});
