<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

class M{public float|string $p="a"; private float|string $q="q"; public array $log=[];
 function __set($n,$v){$this->log[]=$n.":".d($v);} function q(){return d($this->q);}}
class G{public float|string $p="a"; private float|string $h="h"; function __get($n){return "got:$n";}}
class MI{private float|string $q="q"; public array $log=[]; function __set($n,$v){$this->log[]=d($v);$this->q=$v;} function q(){return d($this->q);}}
class MU{public float|string $p; public array $log=[]; function __set($n,$v){$this->log[]=$n.":".d($v);}}
class MT{public float|string $p="a"; function __set($n,$v){throw new LogicException("set $n ".d($v));}}
t(function(){$o=new M;$o->p=5;return d($o->p).implode(",",$o->log);});
t(function(){$o=new M;unset($o->p);$o->p=5;return (isset($o->p)?d($o->p):"unset")."|".implode(",",$o->log);});
t(function(){$o=new M;unset($o->p);$o->p="s";return (isset($o->p)?d($o->p):"unset")."|".implode(",",$o->log);});
t(function(){$o=new M;$o->q=5;return $o->q()."|".implode(",",$o->log);});
t(function(){$o=new M;$o->q="s";return $o->q()."|".implode(",",$o->log);});
t(function(){$o=new M;$o->nope=5;return implode(",",$o->log);});
t(function(){$o=new MU;$o->p=5;return d($o->p)."|".implode(",",$o->log);});
t(function(){$o=new MU;$o->p=5;unset($o->p);$o->p=6;return (isset($o->p)?d($o->p):"unset")."|".implode(",",$o->log);});
t(function(){$o=new MI;$o->q=5;return $o->q()."|".implode(",",$o->log);});
t(function(){$o=new MI;$n='q';$o->$n=5;return $o->q()."|".implode(",",$o->log);});
t(function(){$o=new G;$o->p=5;return d($o->p);});
t(function(){$o=new G;try{$o->h=5;}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){$o=new G;try{$o->h="s";}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){$o=new MT;$o->p=5;return d($o->p);});
t(function(){$o=new MT;unset($o->p);try{$o->p=5;}catch(LogicException $e){return $e->getMessage()."|".(isset($o->p)?"set":"unset");}return d($o->p);});
t(function(){$o=new MT;unset($o->p);try{$o->p=5;}catch(LogicException $e){}$o2=new MT;$o2->p=6;return d($o2->p);});
t(function(){$w=new stdClass;$w->o=new M;unset($w->o->p);$w->o->p=5;return (isset($w->o->p)?d($w->o->p):"unset")."|".implode(",",$w->o->log);});
t(function(){$w=new stdClass;$w->o=new M;$w->o->q=5;return $w->o->q()."|".implode(",",$w->o->log);});
t(function(){$w=new stdClass;$w->o=new M;$w->o->p=5;return d($w->o->p)."|".implode(",",$w->o->log);});
t(function(){$w=new stdClass;$w->o=new MT;unset($w->o->p);try{$w->o->p=5;}catch(LogicException $e){return $e->getMessage();}return d($w->o->p);});
t(function(){$w=new stdClass;$w->o=new G;try{$w->o->h=5;}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
t(function(){$w=new stdClass;$w->o=new G;try{$w->o->h="s";}catch(Error $e){return get_class($e).":".$e->getMessage();}return "noerr";});
// __set recursion guard: inside __set write to same inaccessible... declared public unset
class MR{public float|string $p; public array $log=[]; function __construct(){unset($this->p);} function __set($n,$v){$this->log[]=d($v);$this->$n=$v;}}
t(function(){$o=new MR;$o->p=5;return d($o->p)."|".implode(",",$o->log);});
t(function(){$o=new MR;$o->p=5;$o->p=6;return d($o->p)."|".implode(",",$o->log);});
