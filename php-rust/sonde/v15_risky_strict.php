<?php
declare(strict_types=1);

function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function s(callable $f, callable $g){ try{$r=$f();$m='ok '.(is_object($r)?get_class($r):var_export($r,true));}catch(\Throwable $e){$m=get_class($e).': '.$e->getMessage();} try{$st=var_export($g(),true);}catch(\Throwable $e){$st='ST-'.get_class($e).$e->getMessage();} return str_replace(["\n","  "],'',$m.' | '.$st);}
class A{ public int $i=1; public ?int $ni=1; public int|string $is=1; public float $f=1.5; public float|string $fs="s"; public A|float|null $af=null; public int|float $if=1; public mixed $m=1; public $u=1; public string $s="5"; public bool $b=true; public array $arr=[1,2];
 public static int $si=1; public static float|string $sfs="s"; public static int|float $sif=1; public static $su=1; public static ?int $sni=1;
 public function mfs(float|string &$x){return $x;} public static function sfs(float|string &$x){return $x;} }
function fs(float|string &$x){return $x;}
function af(A|float|null &$x){return $x;}
function fl(float &$x){return $x;}
function fb(float|bool &$x){return $x;}
function nf(?float &$x){return $x;}


class G{ private int $i=1; private int|float $if=1; public function &__get($n){ if($n==='a') return $this->i; return $this->if; } function st(){return [$this->i,$this->if];} }
class AA implements ArrayAccess{ public int $i=1; public int|float $if=1; function &offsetGet($k): mixed { if($k==='a') return $this->i; return $this->if; } function offsetSet($k,$v): void {} function offsetExists($k): bool {return true;} function offsetUnset($k): void {} }
class RO{ function __construct(public readonly int $i=1, public readonly float|string $fs=1, public readonly int|float $if=1){} }
class H{ public int $v=1; public int|float $w=1; public $h { &get => $this->v; } public $k { &get => $this->w; } public float|string $set { set(int|float|string $x) { $this->set = $x; } } }
class B3{ public int $a=1; public int|float $b=2; public $c=3; public float|string $d="z"; }
function &g(A $o){ yield $o->i; yield $o->if; yield $o->m; }
function &rf(A $o){ return $o->i; } function &rf2(A $o){ return $o->if; }
function dn(float|string|null &$x=null){return $x;} function dd(float|string &$x=1){return $x;}
function vr(float|string &...$xs){return $xs;}
function two(float|string &$a, int|string &$b){return [$a,$b];} function two2(int &$a, float|string &$b){return [$a,$b];} function two3(float|string &$a, float &$b){return [$a,$b];}
function outer(int|float &$x){ fs($x); return $x; }

t(function(){ $g=new G; return s(fn()=>fs($g->a), fn()=>$g->st()); });
t(function(){ $g=new G; return s(fn()=>fs($g->b), fn()=>$g->st()); });
t(function(){ $g=new AA; return s(fn()=>fs($g['a']), fn()=>[$g->i,$g->if]); });
t(function(){ $g=new AA; return s(fn()=>fs($g['b']), fn()=>[$g->i,$g->if]); });
t(function(){ $g=new RO; return s(fn()=>fs($g->i), fn()=>[$g->i,$g->fs,$g->if]); });
t(function(){ $g=new RO; return s(fn()=>fs($g->if), fn()=>[$g->i,$g->fs,$g->if]); });
t(function(){ $g=new H; return s(fn()=>fs($g->h), fn()=>[$g->v,$g->w]); });
t(function(){ $g=new H; return s(fn()=>fs($g->k), fn()=>[$g->v,$g->w]); });
t(function(){ $g=new H; $g->set=5; return $g->set; });
t(function(){ $b=new B3; $log=[]; foreach($b as $k=>&$v){ try{ fs($v); }catch(TypeError $e){ $log[]=$k; } } unset($v); return [$log,(array)$b]; });
t(function(){ $o=new A; $log=[]; foreach($o->arr as $k=>&$v){ fs($v); } unset($v); return $o->arr; });
t(function(){ $o=new A; $log=[]; foreach(g($o) as $k=>&$v){ try{ fs($v); }catch(TypeError $e){ $log[]=$k; } } unset($v); return [$log,$o->i,$o->if,$o->m]; });
t(function(){ $o=new A; return s(fn()=>fs(rf($o)), fn()=>$o->i); });
t(function(){ $o=new A; return s(fn()=>fs(rf2($o)), fn()=>$o->if); });
t(function(){ $o=new A; return s(function() use($o){ $r=&rf($o); return fs($r); }, fn()=>$o->i); });
t(fn()=>[dn(),dd()]);
t(function(){ $o=new A; return s(fn()=>dn($o->i), fn()=>$o->i); });
t(function(){ $o=new A; return s(fn()=>dn($o->ni), fn()=>$o->ni); });
t(function(){ $o=new A; return s(fn()=>vr($o->if,$o->i), fn()=>[$o->i,$o->if]); });
t(function(){ $a=1;$b=2; $r=vr($a,$b); return [$r,$a,$b]; });
t(function(){ $x=1; return s(function() use(&$x){ return two($x,$x); }, function() use(&$x){ return $x; }); });
t(function(){ $x=1; return s(function() use(&$x){ return two2($x,$x); }, function() use(&$x){ return $x; }); });
t(function(){ $o=new A; return s(fn()=>two3($o->if,$o->if), fn()=>$o->if); });
t(function(){ $o=new A; return s(fn()=>two3($o->i,$o->i), fn()=>$o->i); });
t(function(){ $o=new A; return s(fn()=>outer($o->i), fn()=>$o->i); });
t(function(){ $o=new A; return s(fn()=>outer($o->if), fn()=>$o->if); });
t(function(){ $x=1; return [outer($x),$x]; });
