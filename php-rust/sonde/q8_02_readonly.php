<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

class R{public readonly float|string $r; public float|string $x="x";
 function __construct($init=null){if($init!==null)$this->r=$init;}
 function set($v){$this->r=$v;return d($this->r);} function g(){return isset($this->r)?d($this->r):"uninit";}}
class RC extends R{function cset($v){$this->r=$v;return d($this->r);}}
final readonly class RK{function __construct(public float|string $a, public float|string|null $b=null){} function w($v){$this->a=$v;}}
class RP{function __construct(public readonly float|string $p=5){} function again($v){$this->__construct($v);return d($this->p);}}
class RCl{public readonly float|string $r; function __construct(){$this->r="o";} function __clone(){$this->r=7;}}
function tr($f,$o){try{$f();}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->g();}return "noerr|".$o->g();}
t(fn()=>(new R)->set(5));
t(function(){$o=new R(5);return $o->g();});
t(function(){$o=new R("a");return tr(fn()=>$o->set(5),$o);});
t(function(){$o=new R("a");return tr(fn()=>$o->set("b"),$o);});
t(function(){$o=new R("a");return tr(function()use($o){$o->r=5;},$o);});
t(function(){$o=new R;return tr(function()use($o){$o->r=5;},$o);});
t(function(){$o=new R;return tr(function()use($o){$o->r="s";},$o);});
t(function(){$o=new RC;return tr(fn()=>$o->cset(5),$o);});
t(function(){$o=new RC("a");return tr(fn()=>$o->cset(5),$o);});
t(function(){$o=new R;$c=function($v){$this->r=$v;};return tr(fn()=>Closure::bind($c,$o,R::class)(5),$o);});
t(function(){$o=new R;$c=function($v){$this->r=$v;};return tr(fn()=>Closure::bind($c,$o,RK::class)(5),$o);});
t(function(){$o=new R("a");$c=function($v){$this->r=$v;};return tr(fn()=>Closure::bind($c,$o,R::class)(5),$o);});
t(function(){$o=new RK(5);return d($o->a,$o->b);});
t(function(){$o=new RK(5,6);try{$o->w(7);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".d($o->a,$o->b);}return d($o->a);});
t(function(){$o=new RK("a");try{$o->a=7;}catch(Error $e){return get_class($e).":".$e->getMessage()."|".d($o->a,$o->b);}return d($o->a);});
t(function(){$o=new RP;return d($o->p);});
t(function(){$o=new RP;try{return $o->again(6);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".d($o->p);}});
t(function(){$o=new RP("s");try{$o->p=6;}catch(Error $e){return get_class($e).":".$e->getMessage()."|".d($o->p);}return d($o->p);});
t(function(){$o=new RCl;$c=clone $o;return d($o->r,$c->r);});
t(function(){$o=new RCl;$c=clone $o;try{$c->r=8;}catch(Error $e){return get_class($e).":".$e->getMessage()."|".d($c->r);}return d($c->r);});
t(function(){$o=new R("a");try{$c=clone($o,['r'=>5]);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->g();}return $c->g()."|".$o->g();});
t(function(){$o=new R("a");try{$c=clone($o,['x'=>5]);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".d($o->x);}return d($c->x,$o->x);});
// loop same site: init then modify
t(function(){$o=new R;$r=[];for($i=0;$i<3;$i++){try{$o->set(5+$i);$r[]="set";}catch(Error $e){$r[]=get_class($e);}$r[]=$o->g();}return implode("|",$r);});
t(function(){$r=[];foreach([new R,new R("a"),new R] as $o){try{$o->set(5);$r[]="set";}catch(Error $e){$r[]=get_class($e);}$r[]=$o->g();}return implode("|",$r);});
