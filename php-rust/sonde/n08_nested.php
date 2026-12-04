<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class N{public float|string $p="n"; private float|string $x="nx"; protected float|string $y="ny"; public A|float|null $af=null; public ?object $o=null; public string $s="s"; public int $i=1;
  function setX($t,$v){$t->o->x=$v;return 1;} function setP($v){$this->o->p=$v;return 1;} function gx(){return $this->x;} function gy(){return $this->y;}}
class KP extends N{function w($t,$v){$t->o->x=$v;return 1;} function wy($t,$v){$t->o->y=$v;return 1;}}
class M{public string $p="m";}
#[AllowDynamicProperties] class DN{public float|string $p="d";}
class NS{public float|string $p="ns"; public array $log=[]; function __set($n,$v){$this->log[]=$n;}}
class Hd{static $o; static ?N $t=null;}
function st($o){return d($o->p,$o->gx(),$o->gy(),$o->af,$o->s,$o->i);}
function gen($o){yield $o; yield $o;}
t(function(){$w=new stdClass;$w->o=new N;$w->o->p=5;return st($w->o);});
t(function(){$a=[new N];$a[0]->p=5;return st($a[0]);});
t(function(){$a=['k'=>['j'=>new N]];$a['k']['j']->p=5;$a['k']['j']->af=6;return st($a['k']['j']);});
t(function(){$o=new N;$n='p';$o->$n=5;$m='af';$o->{$m}=6;return st($o);});
t(function(){$w=new stdClass;$w->o=new N;try{$w->o->x=5;$r='ok';}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.st($w->o);});
t(function(){$w=new stdClass;$w->o=new N;try{$w->o->y=5;$r='ok';}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.st($w->o);});
t(function(){$w=new N;$w->o=new N;$w->setX($w,5);return st($w->o);});
t(function(){$w=new N;$w->o=new N;$w->setP(5);return st($w->o);});
t(function(){$w=new KP;$w->o=new N;try{$w->w($w,5);$r='ok';}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.st($w->o);});
t(function(){$w=new KP;$w->o=new KP;try{$w->w($w,5);$r='ok';}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.st($w->o).d(count((array)$w->o));});
t(function(){$w=new KP;$w->o=new N;try{$w->wy($w,5);$r='ok';}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.st($w->o);});
t(function(){$w=new stdClass;$w->o=new N;$t=[$w->o];$t[0]->s=&$t[0]->p;try{$w->o->p=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.st($w->o);});
t(function(){$w=new stdClass;$w->o=unserialize('O:1:"N":2:{s:1:"p";s:1:"a";s:1:"s";R:2;}');try{$w->o->p=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.st($w->o);});
t(function(){$w=new stdClass;$w->o=new DN;$w->o->zz=5;$w->o->p=6;return d($w->o->zz,$w->o->p);});
t(function(){$w=new stdClass;$w->o=new NS;unset($w->o->p);$w->o->p=5;return d($w->o->log);});
t(function(){$w=new stdClass;$r=[];foreach([new N,new M,new N,new M,new N] as $k=>$ob){$w->o=$ob;try{$w->o->p=$k+5;$r[]='ok';}catch(\Throwable $e){$r[]=get_class($e);}$r[]=d($ob->p);}return implode(',',$r);});
t(function(){Hd::$o=new N;Hd::$o->p=5;Hd::$t=new N;Hd::$t->p=6;return d(Hd::$o->p,Hd::$t->p);});
t(function(){$w=new N;$w->o=new N;$w->o->o=new N;$w->o->o->o=new N;$w->o->o->o->p=5;$w->o->o->af=6;return d($w->o->o->o->p,$w->o->o->af);});
t(function(){$o=new N;foreach(gen($o) as $k=>$ob){$ob->p=$k+5;}return d($o->p);});
t(function(){$GLOBALS['go']=new N;$GLOBALS['go']->p=5;$r=d($GLOBALS['go']->p);unset($GLOBALS['go']);return $r;});
t(function(){$o=new N;$r=&$o;$r->af=6;$r->p=5;return st($o);});
t(function(){$o=new N;$f=function() use(&$o){$o->p=5;};$f();$g=fn()=>$o->af=6;$g();return st($o);});
t(function(){$o=new N;$a=[&$o];$a[0]->p=5;$b=['x'=>&$a];$b['x'][0]->af=6;return st($o);});
t(function(){$o=new N;$c=clone $o;$c->p=6;return d($o->p,$c->p);});
t(function(){$a=[new N,new N,new N];foreach($a as $i=>$ob){$a[$i]->p=$i;}return d($a[0]->p,$a[1]->p,$a[2]->p);});
