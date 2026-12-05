<?php declare(strict_types=1);
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

class S{function __toString(){echo "[ts]";return "7";}}
class P{public float $f=0.0; public int|float $nf=0; public float|string $fs="a"; public ?float $qf=null; public self|float $sf=1.5; public string $s=""; public float|bool $fb=false; public array|float $af=1.0; public string|float|null $sfn=null;
 public readonly float $rf; public readonly float|string $rfs; public static float $sf2=0.0; public static float|string $sfs="s"; public static ?float $sqf=null; public static self|float|null $ssf=null;
 public float $hk=0.0 { set(float $v){ $this->hk=$v*2; } } public float|string $hk2="a" { set { $this->hk2=$value; } }
 public private(set) float|string $av="a"; public float|string $un; public ?P $nx=null; public array $arr=[];
 function __construct(public float|string $pp="p", public ?float $pq=null, protected float|null|string $pr=null){}
 function setr($v){$this->rf=$v;return $this->rf;} function setrfs($v){$this->rfs=$v;return $this->rfs;} function setav($v){$this->av=$v;return $this->av;} function getpr(){return $this->pr;}}
function d($v){return gettype($v).":".json_encode($v);}
t(function(){$o=new P;$o->f=5;return d($o->f);});
t(function(){$o=new P;$o->fs=5;return d($o->fs);});
t(function(){$o=new P;$o->sf=5;return d($o->sf);});
t(function(){$o=new P;$o->qf=5;return d($o->qf);});
t(function(){$o=new P;$o->nf=5;return d($o->nf);});
t(function(){$o=new P;$o->fb=5;return d($o->fb);});
t(function(){$o=new P;$o->af=5;return d($o->af);});
t(function(){$o=new P;$o->sfn=5;return d($o->sfn);});
t(function(){$o=new P;$o->s=5;return d($o->s);});
t(function(){$o=new P;$o->s=new S;return d($o->s);});
t(function(){$o=new P;$o->fs=new S;return d($o->fs);});
t(function(){$o=new P;$o->f=new S;return d($o->f);});
t(function(){$o=new P;return d($o->setr(5));});
t(function(){$o=new P;return d($o->setrfs(5));});
t(function(){$o=new P;$o->setrfs(5);return d($o->setrfs(6));});
t(function(){$o=new P;return d($o->setav(5));});
t(function(){$o=new P;$o->av=5;return d($o->av);});
t(function(){$o=new P;$o->hk=5;return d($o->hk);});
t(function(){$o=new P;$o->hk2=5;return d($o->hk2);});
t(function(){$o=new P;$o->un=5;return d($o->un);});
t(function(){$o=new P;unset($o->fs);$o->fs=5;return d($o->fs);});
t(function(){P::$sf2=5;return d(P::$sf2);});
t(function(){P::$sfs=5;return d(P::$sfs);});
t(function(){P::$sqf=5;return d(P::$sqf);});
t(function(){P::$ssf=5;return d(P::$ssf);});
t(function(){$o=new P;$r=&$o->fs;$r=5;return d($o->fs);});
t(function(){$o=new P;$r=&$o->f;$r=5;return d($o->f);});
t(function(){$o=new P;$r=&$o->fs;$o->fs=5;return d($o->fs);});
t(function(){$o=new P;$r=&$o->fs;unset($r);$o->fs=5;return d($o->fs);});
t(function(){$o=new P;$o->fs+=5;return d($o->fs);});
t(function(){$o=new P;$o->fs=1.5;$o->fs+=5;return d($o->fs);});
t(function(){$o=new P;$o->fs="3";$o->fs++;return d($o->fs);});
t(function(){$o=new P;$o->f++;return d($o->f);});
t(function(){$o=new P;$o->fs=2.5;$o->fs--;return d($o->fs);});
t(function(){$o=new P;$o->fs="z";$o->fs++;return d($o->fs);});
t(function(){$o=new P;$o->fs.="q";return d($o->fs);});
t(function(){$o=new P;$o->fs=3.0;$o->fs.="1";return d($o->fs);});
t(function(){$o=new P;$o->fs??=5;return d($o->fs);});
t(function(){$o=new P;$o->qf??=5;return d($o->qf);});
t(function(){$o=new P;$o->sfn??=5;return d($o->sfn);});
t(function(){$o=new P;$o->nx=new P;$o->nx->fs=5;return d($o->nx->fs);});
t(function(){$o=new P;$o->nx=new P;$o->nx->nx=new P;$o->nx->nx->sf=5;return d($o->nx->nx->sf);});
t(function(){$o=new P;$o->arr['k']=new P;$o->arr['k']->fs=5;return d($o->arr['k']->fs);});
t(function(){$o=new P;$n='fs';$o->$n=5;return d($o->$n);});
t(function(){$o=new P;$n='fs';$o->{$n}=new S;return d($o->$n);});
t(function(){$o=new P(5);return d($o->pp);});
t(function(){$o=new P(pq:5);return d($o->pq);});
t(function(){$o=new P(pr:5);return d($o->getpr());});
t(function(){$o=new P(new S);return d($o->pp);});
t(function(){$o=new P;[$o->fs,$o->sf]=[5,6];return d([$o->fs,$o->sf]);});
t(function(){$o=new P;foreach([5] as $o->fs){}return d($o->fs);});
t(function(){$o=new P;$o->fs=$o->sf=5;return d([$o->fs,$o->sf]);});
t(function(){$o=new P;$c=clone $o;$c->fs=5;return d([$o->fs,$c->fs]);});
t(function(){$o=new P;$x=5;$o->fs=$x;$x=6;return d([$o->fs,$x]);});
t(function(){$o=new P;$x=5;$y=&$x;$o->fs=$y;return d([$o->fs,$x]);});
t(function(){$o=new P;$o->fs=PHP_INT_MAX;return d($o->fs);});
t(function(){$o=new P;$o->fs=true;return d($o->fs);});
t(function(){$o=new P;$o->fs=null;return d($o->fs);});
t(function(){$o=new P;$o->sfn=null;return d($o->sfn);});
t(function(){$o=new P;$o->f=null;return d($o->f);});
t(function(){$o=new P;$o->f="5";return d($o->f);});
t(function(){$o=new P;$o->sf=$o;return get_class($o->sf);});
t(function(){$o=new P;$o->sf=new stdClass;return 1;});
t(function(){$o=new P;try{$o->fs=[];}catch(TypeError $e){} $o->f=5;return d($o->f);});
t(function(){$o=new P;try{$o->s=5;}catch(TypeError $e){} $r=&$o->fs; try{$o->fs=5;}catch(TypeError $e){return "TE ".$e->getMessage();} return d($o->fs);});
t(function(){$a=['fs'=>5,'sf'=>6,'f'=>7];$o=new P;foreach($a as $k=>$v){$o->$k=$v;}return d([$o->fs,$o->sf,$o->f]);});
t(function(){$o=new P;$rp=new ReflectionProperty('P','fs');$rp->setValue($o,5);return d($o->fs);});
t(function(){$o=unserialize('O:1:"P":1:{s:2:"fs";i:5;}');return d($o->fs);});
t(function(){$o=new P;$f=function(){$this->pr=5;return $this->pr;};return d($f->call($o));});
t(function(){$o=new P;$f=Closure::bind(function($o){$o->pr=5;return $o->pr;},null,'P');return d($f($o));});

