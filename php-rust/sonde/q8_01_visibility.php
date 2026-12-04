<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

class V{private float|string $pv="a"; protected float|string $pt="b"; public float|string $pu="c";
 function all(){return d($this->pv,$this->pt,$this->pu);} function wr($o,$v){$o->pv=$v;return $o->all();}
 static function swr($o,$v){$o->pt=$v;return $o->all();}}
class Sib extends V{function wsib($o,$v){$o->pt=$v;return $o->all();} function wpriv($o,$v){$o->pv=$v;return $o->all();}}
class Other{function w($o,$n,$v){$o->$n=$v;return $o->all();} function w2($o,$v){$o->pv=$v;return $o->all();} function w3($o,$v){$o->pt=$v;return $o->all();}}
t(function(){$o=new V;try{$o->pv=5;}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}return $o->all();});
t(function(){$o=new V;try{$o->pv="s";}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}return $o->all();});
t(function(){$o=new V;try{$o->pt=5;}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}return $o->all();});
t(function(){$o=new V;try{$o->pt=1.5;}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}return $o->all();});
t(fn()=>(new V)->wr(new V,5));
t(fn()=>V::swr(new V,5));
t(fn()=>(new Sib)->wsib(new V,5));
t(fn()=>(new Sib)->wsib(new Sib,5));
t(function(){$o=new V;try{return (new Sib)->wpriv($o,5);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}});
t(function(){$o=new Sib;try{return (new Sib)->wpriv($o,5);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}});
t(function(){$o=new Sib;try{return (new Sib)->wpriv($o,"s");}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}});
t(function(){$o=new V;try{return (new Other)->w2($o,5);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}});
t(function(){$o=new V;try{return (new Other)->w3($o,5);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}});
t(function(){$o=new V;try{return (new Other)->w($o,'pv',5);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}});
t(function(){$o=new V;try{return (new Other)->w($o,'pt',5);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}});
t(function(){$o=new V;$c=function($v){$this->pv=$v;return $this->all();};return Closure::bind($c,$o,V::class)(5);});
t(function(){$o=new V;$c=function($v){$this->pv=$v;return $this->all();};try{return Closure::bind($c,$o,Other::class)(5);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}});
t(function(){$o=new V;$c=function($v){$this->pt=$v;return $this->all();};try{return Closure::bind($c,$o,Other::class)(5);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}});
t(function(){$o=new V;$c=static function($o,$v){$o->pv=$v;return $o->all();};try{return $c($o,5);}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}});
t(function(){$o=new V;$c=static function($o,$v){$o->pv=$v;return $o->all();};return Closure::bind($c,null,V::class)($o,5);});
t(function(){$o=new V;$c=function($v){$this->pv=$v;return $this->all();};try{return $c->call($o,5);}catch(Error $e){return get_class($e).":".$e->getMessage();}});
t(function(){$o=new V;$c=fn($o,$v)=>$o->pt=$v;try{$r=$c($o,5);return d($r).$o->all();}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$o->all();}});
// loop: same site, alternating scope objects
t(function(){$r=[];foreach([new V,new Sib,new V] as $o){try{$o->pt=5;$r[]="set";}catch(Error $e){$r[]=get_class($e);}$r[]=$o->all();}return implode("|",$r);});
