<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class L{public float|string $p="x"; public string $s="s"; public A|float|null $af=null; public int $n=0;
  function __construct(){$this->n=1; echo "[ctor]";}}
function mkg(){return (new ReflectionClass(L::class))->newLazyGhost(function($o){echo "[init]";$o->n=2;});}
function mkp(?L $real=null){return (new ReflectionClass(L::class))->newLazyProxy(function($o) use($real){echo "[pinit]";if($real)return $real;$r=new L;return $r;});}
function wp($o,$v){$o->p=$v;return 1;}
function st($o){return d($o->p,$o->s,$o->af,$o->n);}
t(function(){$o=mkg();$o->p=5;return st($o);});
t(function(){$o=mkp();$o->p=5;return st($o);});
t(function(){$real=new L;$real->s=&$real->p;$o=mkp($real);try{$o->p=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.' '.st($real);});
t(function(){$real=new L;$real->s=&$real->p;$o=mkp($real);$o->n=7;try{$o->p=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.' '.st($real);});
t(function(){$real=new L;$real->s=&$real->p;$o=mkp($real);$r=[];foreach([5,6,7] as $v){try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($real);}return implode(' ; ',$r);});
t(function(){$real=new L;$a=[$real];$a[0]->s=&$a[0]->p;$o=mkp($real);$r=[];foreach([5,6,7] as $v){try{wp($o,$v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($real);}return implode(' ; ',$r);});
t(function(){$real=new L;$a=[$real];$a[0]->s=&$a[0]->p;$o=mkp($real);$w=new stdClass;$w->o=$o;try{$w->o->p=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.' '.st($real);});
t(function(){$real=new L;$a=[$real];$a[0]->s=&$a[0]->p;$o=mkp($real);$n='p';try{$o->$n=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.' '.st($real);});
t(function(){$r=[];foreach([mkg(),new L,mkp(),mkg()] as $k=>$o){try{wp($o,$k+5);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=st($o);}return implode(' ; ',$r);});
t(function(){$o=(new ReflectionClass(L::class))->newLazyGhost(function($o){echo "[init]";$o->s=&$o->p;});try{$o->p=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.' '.st($o);});
t(function(){$o=(new ReflectionClass(L::class))->newLazyGhost(function($o){echo "[init]";throw new RuntimeException("boom");});try{$o->p=5;$r='ok';}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r;});
t(function(){$o=(new ReflectionClass(L::class))->newLazyGhost(function($o){echo "[init]";throw new RuntimeException("boom");});try{$o->p=true;$r='ok';}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r;});
t(function(){$o=mkg();$w=new stdClass;$w->o=$o;$w->o->p=5;return st($o);});
t(function(){$o=mkp();$w=[$o];$w[0]->af=5;return st($o);});
t(function(){$o=mkg();$rc=new ReflectionClass(L::class);$rc->getProperty('p')->skipLazyInitialization($o);$o->p=5;$i=$rc->isUninitializedLazyObject($o);return d($i,$o->p);});
t(function(){$o=mkg();$rc=new ReflectionClass(L::class);$rc->getProperty('p')->setRawValueWithoutLazyInitialization($o,5);$i=$rc->isUninitializedLazyObject($o);return d($i,$o->p);});
t(function(){$o=mkp();$o->af=5;$o->p=6;$real=(new ReflectionClass(L::class))->initializeLazyObject($o);return st($real);});
