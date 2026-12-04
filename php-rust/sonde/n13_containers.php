<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class T{public float|string $p="t"; public A|float|null $af=null; public string $s="s";
  function __construct($v=null){if($v!==null){$this->p=$v;}}
  function __destruct(){if(isset($GLOBALS['dl'])){try{$this->p=5;$GLOBALS['dl'][]=d($this->p);}catch(\Throwable $e){$GLOBALS['dl'][]=get_class($e);}}}
  function __clone(){$this->p=6;}
  function __wakeup(){$this->af=7;}
  static function __set_state($a){$o=new T;$o->p=$a['p'];return $o;}}
class U2{public float|string $p="u"; function __unserialize(array $d){$this->p=$d['p'];} function __serialize():array{return ['p'=>5];}}
class Dz{function __destruct(){ if(isset($GLOBALS['tgt'])){try{$GLOBALS['tgt']->s=5;}catch(\Throwable $e){$GLOBALS['dl2']=get_class($e);}} }}
class Tz{public Dz|float|null $af=null; public string $s="s"; public float|string $p="p";}
t(function(){$o=new T(5);return d($o->p);});
t(function(){$GLOBALS['dl']=[];$o=new T;unset($o);$r=d($GLOBALS['dl']);unset($GLOBALS['dl']);return $r;});
t(function(){$o=new T;$c=clone $o;return d($o->p,$c->p);});
t(function(){$o=unserialize(serialize(new T));return d($o->af);});
t(function(){$o=unserialize(serialize(new U2));return d($o->p);});
t(function(){$o=T::__set_state(['p'=>5]);return d($o->p);});
t(function(){$o=new T;$w=WeakReference::create($o);$w->get()->p=5;return d($o->p);});
t(function(){$o=new T;$m=new WeakMap;$m[$o]=$o;try{$m[$o]->p=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.d($o->p);});
t(function(){$o=new T;$s=new SplObjectStorage;$s->attach($o);foreach($s as $x){$x->p=5;}$s->rewind();$s->current()->af=6;return d($o->p,$o->af);});
t(function(){$o=new T;$a=new ArrayObject([$o]);foreach($a as $x){$x->p=5;}$it=$a->getIterator();$it->current()->af=6;return d($o->p,$o->af);});
t(function(){$o=new T;$a=new ArrayObject(['k'=>$o]);try{$a['k']->p=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.d($o->p);});
t(function(){$o=new T;$a=new SplFixedArray(1);$a[0]=$o;try{$a[0]->p=5;$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.d($o->p);});
t(function(){$o=new Tz;$o->af=new Dz;$GLOBALS['tgt']=$o;$o->af=5;$r=d($o->af,$o->s,$GLOBALS['dl2']??null);unset($GLOBALS['tgt'],$GLOBALS['dl2']);return $r;});
t(function(){$o=new Tz;$o->af=new Dz;$GLOBALS['tgt']=$o;$r=[];foreach([5,new Dz,6] as $v){$o->af=$v;$r[]=d($o->af,$o->s,$GLOBALS['dl2']??null);}unset($GLOBALS['tgt'],$GLOBALS['dl2']);return implode(',',$r);});
t(function(){$o=new T;$q=new SplQueue;$q->push($o);$q->top()->p=5;$st=new SplStack;$st->push($o);$st->pop()->af=6;return d($o->p,$o->af);});
t(function(){$o=new T;$g=(function() use($o){$x=yield $o;$o->p=$x;return $o;})();$g->current()->af=5;$g->send(6);return d($o->p,$o->af,$g->getReturn()->p);});
t(function(){$o=new T;$f=new Fiber(function() use($o){$v=Fiber::suspend(1);$o->p=$v;});$f->start();$f->resume(5);return d($o->p);});
t(function(){$o=new T;$a=[$o,$o];array_walk($a,function($x,$k){$x->p=$k+5;});return d($o->p);});
