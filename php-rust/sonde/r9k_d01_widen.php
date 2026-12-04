<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
class A{ public float|string $fs='s'; public self|float|null $sf=null; public ?float $nf=null; public int|float $if=0; public float $f=0.0; public float|bool $fb=false; public array|float $af=[]; public static float|string $sfs='s';
 function __construct(public float|string $pp='p', public readonly float|string $ro='r'){}
 function setIn($v){$this->fs=$v;return $this->fs;} }
class Hk{ public float|string $h { set { $this->h=$value; } get => $this->h; } public float|string $plain='x'; }
final class Asym{ public private(set) float|string $v='a'; function set($x){$this->v=$x;return $this->v;} }
class Mag{ private float|string $hid='h'; function __set($n,$v){$this->hid=$v;} function __get($n){return $this->hid;} }
function p(float|string $a){return $a;} function pd(float|string $a=5){return $a;} function pr(float|string &$a){return $a;} function pv(float|string ...$a){return $a;}
function rt($v):float|string{return $v;} function rn($v):?float{return $v;}
function vd($v){return var_export($v,true);}
t(fn()=>vd(p(5)));
t(fn()=>vd(pd()));
t(function(){$x=5;return vd(pr($x)).vd($x);});
t(fn()=>vd(pv(1,2)));
t(fn()=>vd(pv(...[1,'k'=>2])));
t(fn()=>vd(rt(5)));
t(fn()=>vd(rn(5)));
t(function(){$o=new A;$o->fs=5;return vd($o->fs);});
t(function(){$o=new A;$o->sf=5;return vd($o->sf);});
t(function(){$o=new A;$o->nf=5;return vd($o->nf);});
t(function(){$o=new A;$o->if=5;return vd($o->if);});
t(function(){$o=new A;$o->f=5;return vd($o->f);});
t(function(){$o=new A;$o->fb=5;return vd($o->fb);});
t(function(){$o=new A;$o->af=5;return vd($o->af);});
t(function(){A::$sfs=5;return vd(A::$sfs);});
t(function(){$o=new A(5,6);return vd($o->pp).vd($o->ro);});
t(function(){$o=new A(ro:6);return vd($o->pp).vd($o->ro);});
t(function(){$o=new A;return vd($o->setIn(7));});
t(function(){$o=new A;$r=&$o->fs;$r=5;return vd($o->fs);});
t(function(){$o=new A;$r=&$o->fs;$o->fs=5;return vd($o->fs).vd($r);});
t(function(){$o=new A;$n='fs';$o->$n=5;return vd($o->fs);});
t(function(){$o=new A;$o->fs+=0;return vd($o->fs);});
t(function(){$o=new A;$o->fs=1;$o->fs++;return vd($o->fs);});
t(function(){$o=new A;$o->if=1;$o->if+=1;return vd($o->if);});
t(function(){$o=new A;$o->fs=PHP_INT_MAX;return vd($o->fs);});
t(function(){$o=new A;$o->fs=true;return vd($o->fs);});
t(function(){$o=new A;$o->fs=null;return vd($o->fs);});
t(function(){$o=new A;$o->fs=[];return vd($o->fs);});
t(function(){$o=new Hk;$o->h=5;return vd($o->h);});
t(function(){$o=new Hk;$o->plain=5;return vd($o->plain);});
t(function(){$o=new Asym;return vd($o->set(5));});
t(function(){$o=new Asym;$o->v=5;return vd($o->v);});
t(function(){$o=new Mag;$o->hid=5;return vd($o->hid);});
t(function(){$o=new A;[$o->fs,$o->nf]=[1,2];return vd($o->fs).vd($o->nf);});
t(function(){$o=new A;foreach([3] as $o->fs);return vd($o->fs);});
t(function(){$o=new A;$o->fs=$o->if=4;return vd($o->fs).vd($o->if);});
t(function(){$o=new A;$c=clone $o;$c->fs=4;return vd($o->fs).vd($c->fs);});
t(function(){$o=new A;$a=[$o];$a[0]->fs=4;return vd($o->fs);});
t(function(){$o=new A;$o->af=[1];$o->af[]=2;return vd($o->af);});
t(function(){$o=new A;$o->sf=$o;$o->sf->sf=3;return vd($o->sf===$o);});
t(function(){$o=new A;$f=function($v){$this->fs=$v;};$f->call($o,3);return vd($o->fs);});
t(function(){$o=new A;$f=fn($v)=>$o->fs=$v;return vd($f(3)).vd($o->fs);});
t(function(){$o=unserialize('O:1:"A":1:{s:2:"fs";i:5;}');return vd($o->fs);});
t(function(){$o=new A;$o->fs=5;return serialize($o->fs).json_encode($o->fs).gettype($o->fs);});
