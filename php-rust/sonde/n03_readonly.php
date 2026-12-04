<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class R{public readonly float|string $r; public readonly A|float|null $af;
  function __construct($v=null){if($v!==null){$this->r=$v;}}
  function init($v){$this->r=$v;return $this->r;}
  function initaf($v){$this->af=$v;return $this->af;}
  function __clone(){ if(isset($GLOBALS['cl'])){$this->r=$GLOBALS['cl'];} } }
final readonly class RC{public float|string $r; function __construct($v=null){if($v!==null)$this->r=$v;} function init($v){$this->r=$v;return $this->r;}}
class PR{function __construct(public readonly float|string $r=1, public readonly A|float $af=2){}}
function wr($o,$v){$o->r=$v;return 1;}
t(function(){$o=new R(5);return d($o->r);});
t(function(){$o=new R;$o->init(5);return d($o->r);});
t(function(){$o=new R;$o->init(5);try{$o->init(6);}catch(\Throwable $e){return get_class($e).':'.$e->getMessage().d($o->r);}return d($o->r);});
t(function(){$r=[];foreach([5,"s",6,7] as $v){$o=new R;$r[]=d($o->init($v));try{$o->init($v);$r[]='second ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=d($o->r);}return implode(',',$r);});
t(function(){$o=new R;$r=[];foreach([5,6,7] as $v){try{$o->init($v);$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=d($o->r);}return implode(',',$r);});
t(fn()=>seq('a','wr',[new R,new R("a"),new R],[5,5,6,6,7,7],'r'));
t(function(){$o=new R;$o->r=5;return g($o,'r');});
t(function(){$o=new R("a");$o->r=5;return g($o,'r');});
t(function(){$o=new R("a");$GLOBALS['cl']=5;$c=clone $o;unset($GLOBALS['cl']);return d($o->r,$c->r);});
t(function(){$o=new R(5);$GLOBALS['cl']=6;$c=clone $o;$d=clone $c;unset($GLOBALS['cl']);return d($o->r,$c->r,$d->r);});
t(function(){$o=new R("a");$r=[];foreach([5,"s",6] as $v){$GLOBALS['cl']=$v;$c=clone $o;$r[]=d($c->r);}unset($GLOBALS['cl']);return implode(',',$r);});
t(function(){$o=new RC(5);return d($o->r);});
t(function(){$o=new RC;$o->init(5);try{$o->init(6);}catch(\Throwable $e){return get_class($e).':'.$e->getMessage().d($o->r);}return d($o->r);});
t(function(){$o=new RC;$o->r=5;return g($o,'r');});
t(function(){$o=new PR;return d($o->r,$o->af);});
t(function(){$o=new PR(5,6);return d($o->r,$o->af);});
t(function(){$o=new PR(5,6);try{$o->__construct(7,8);}catch(\Throwable $e){return get_class($e).':'.$e->getMessage().d($o->r,$o->af);}return d($o->r,$o->af);});
t(function(){$r=[];for($i=0;$i<4;$i++){$o=new PR($i,$i+1);$r[]=d($o->r,$o->af);try{$o->r=9;}catch(\Throwable $e){$r[]=get_class($e);}}return implode(',',$r);});
t(function(){$o=new R;$o->initaf(5);try{$o->initaf(6);}catch(\Throwable $e){return get_class($e).':'.$e->getMessage().d($o->af);}return d($o->af);});
t(function(){$o=new R;try{$o->init(true);}catch(\Throwable $e){}$o->init(5);return d($o->r);});
t(function(){$o=new R;try{$o->init([]);}catch(\Throwable $e){}$r=[];try{$o->r=5;}catch(\Throwable $e){$r[]=get_class($e).':'.$e->getMessage();}$r[]=g($o,'r');$o->init(6);$r[]=d($o->r);return implode(',',$r);});
t(function(){$o=new R(5);$c=clone($o,['r'=>6]);return d($o->r,$c->r);});
t(function(){$o=new PR(5,6);$c=clone($o,['r'=>7,'af'=>8]);return d($o->r,$c->r,$c->af);});
