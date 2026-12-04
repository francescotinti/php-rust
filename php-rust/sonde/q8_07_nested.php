<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

class N{public float|string $fs="a"; public string $s="s"; private float|string $pv="p"; public ?N $o=null; public array $arr=[]; public static ?N $inst=null;
 function pv(){return d($this->pv);} function inner($v){$this->o->pv=$v;return $this->o->pv();} function innerfs($v){$this->o->fs=$v;return d($this->o->fs);}
 function __destruct(){}}
class Dt{public static $log=[]; public $throw=false; function __destruct(){self::$log[]="dtor"; if($this->throw)throw new RuntimeException("dtor");}}
class H{public Dt|float|string $v="a"; public ?H $o=null;}
function mk(){$n=new N;$n->o=new N;return $n;}
t(function(){$n=mk();$n->o->fs=5;return d($n->o->fs);});
t(function(){$n=mk();try{$n->o->pv=5;}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$n->o->pv();}return "noerr|".$n->o->pv();});
t(function(){$n=mk();try{$n->o->pv="s";}catch(Error $e){return get_class($e).":".$e->getMessage()."|".$n->o->pv();}return "noerr|".$n->o->pv();});
t(fn()=>mk()->inner(5));
t(fn()=>mk()->innerfs(5));
t(function(){N::$inst=new N;N::$inst->fs=5;$r=d(N::$inst->fs);N::$inst=null;return $r;});
t(function(){$n=new N;$n->arr['k']=new N;$n->arr['k']->fs=5;return d($n->arr['k']->fs);});
t(function(){$a=['x'=>['y'=>new N]];$a['x']['y']->fs=5;return d($a['x']['y']->fs);});
t(function(){$GLOBALS['gq']=new N;$GLOBALS['gq']->fs=5;$r=d($GLOBALS['gq']->fs);unset($GLOBALS['gq']);return $r;});
t(function(){$n=new N;$n->{'f'.'s'}=5;return d($n->fs);});
t(function(){$n=mk();$p='o';$q='fs';$n->o->$q=5;return d($n->o->fs);});
t(function(){$n=mk();$n->o->fs??=5;return d($n->o->fs);});
t(function(){$n=new H;unset($n->v);try{$n->v??=5;}catch(TypeError $e){return "TE";}return d($n->v);});
t(function(){$n=mk();[$n->o->fs,$x]=[5,6];return d($n->o->fs,$x);});
t(function(){$n=mk();foreach([5=>7] as $n->o->fs=>$v){}return d($n->o->fs);});
t(function(){$n=mk();$x=$n->o->fs=5;return d($n->o->fs);});
t(function(){$n=mk();$n->o->fs=&$n->o->s;try{$n->o->fs=5;}catch(TypeError $e){return "TE|".d($n->o->fs,$n->o->s);}return "noerr|".d($n->o->fs,$n->o->s);});
t(function(){$n=mk();$r=&$n->o->fs;$n->o->fs=5;return d($r);});
t(function(){$n=mk();$f=function()use($n){$n->o->fs=5;};$f();return d($n->o->fs);});
t(function(){$n=mk();$g=(function()use($n){$n->o->fs=yield;})();$g->current();$g->send(5);return d($n->o->fs);});
// destructor of the old value
t(function(){Dt::$log=[];$h=new H;$h->v=new Dt;$h->v=5;return d($h->v)."|".implode(",",Dt::$log);});
t(function(){Dt::$log=[];$h=new H;$h->v=new Dt;$h->v->throw=true;try{$h->v=5;}catch(Throwable $e){$z=$h->o??$h;if($z->v instanceof Dt)$z->v->throw=false;return get_class($e)."|".d($h->v)."|".implode(",",Dt::$log);}return "noerr|".d($h->v)."|".implode(",",Dt::$log);});
t(function(){Dt::$log=[];$h=new H;$h->v=new Dt;$h->v->throw=true;try{$h->v=1.5;}catch(Throwable $e){$z=$h->o??$h;if($z->v instanceof Dt)$z->v->throw=false;return get_class($e)."|".d($h->v)."|".implode(",",Dt::$log);}return "noerr|".d($h->v)."|".implode(",",Dt::$log);});
t(function(){Dt::$log=[];$h=new H;$h->o=new H;$h->o->v=new Dt;$h->o->v->throw=true;try{$h->o->v=5;}catch(Throwable $e){$z=$h->o??$h;if($z->v instanceof Dt)$z->v->throw=false;return get_class($e)."|".d($h->o->v)."|".implode(",",Dt::$log);}return "noerr|".d($h->o->v)."|".implode(",",Dt::$log);});
t(function(){Dt::$log=[];$h=new H;$h->o=new H;$h->o->v=new Dt;$h->o->v->throw=true;try{$h->o->v=1.5;}catch(Throwable $e){$z=$h->o??$h;if($z->v instanceof Dt)$z->v->throw=false;return get_class($e)."|".d($h->o->v)."|".implode(",",Dt::$log);}return "noerr|".d($h->o->v)."|".implode(",",Dt::$log);});
