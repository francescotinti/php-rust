<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

set_error_handler(function($no,$s,$f,$l){ echo "[eh $no $s @$l]"; return true; });
enum Z:int { case A=1; case B=2; static function mk(){ return [static::from(...), self::tryFrom(...), Z::from(...)]; } const C=self::A; }
enum P { case X; }
namespace\foo();
function foo(){}
t('from named', fn()=>Z::from(value:1)->name);
t('from named bad', fn()=>Z::from(v:1));
t('from spread', fn()=>Z::from(...['value'=>2])->name);
t('from spread 2', fn()=>Z::from(...['value'=>2],...[3]));
t('from spread dup', fn()=>Z::from(...['value'=>2],...['value'=>3]));
t('from pos+name', fn()=>Z::from(1,value:2));
t('tryFrom named', fn()=>Z::tryFrom(value:7));
t('tryFrom str', fn()=>Z::tryFrom(value:'2')->name);
t('tryFrom bad str', fn()=>Z::tryFrom(value:'x'));
t('cufa', fn()=>call_user_func_array(['Z','from'],['value'=>1])->name);
t('cufa bad', fn()=>call_user_func_array('Z::from',['x'=>1]));
t('cufa 2', fn()=>call_user_func_array('Z::tryFrom',[1,2]));
t('fcc', fn()=>array_map(fn($f)=>$f(1)->name, Z::mk()));
t('fcc named', fn()=>array_map(fn($f)=>$f(...['value'=>1])->name, Z::mk()));
t('fcc bad', fn()=>(Z::mk()[0])(...['q'=>1]));
t('pure from', fn()=>P::from(1));
t('pure cases', fn()=>count(P::cases(...)()));
t('cases named', fn()=>Z::cases(...['x'=>1]));
t('const', fn()=>Z::C->value);
#[\Deprecated] function d0(){ return 0; }
#[\Deprecated(since:"1.2", message:"m")] function d1(&$r, ...$v){ $r=1; return $v; }
#[Deprecated] function d2(int $a){ return $a; }
class DC { #[\Deprecated("ctor")] function __construct(public $a=1){} #[\Deprecated("st")] static function s($a,$b=2){ return [$a,$b]; } #[\Deprecated("inv")] function __invoke($x){ return $x; }
  #[\Deprecated("m")] function m($a){ return $a; } static function mk(){ return static::s(...); } }
t('d0', fn()=>d0());
t('d0 cufa', fn()=>call_user_func_array('d0',[]));
t('d0 fcc', fn()=>(d0(...))());
t('d0 map', fn()=>array_map('d0',[]));
t('d1 named', function(){ $x=0; return [d1(...['r'=>&$x,'k'=>2]),$x]; });
t('d1 cufa val', function(){ return call_user_func_array('d1',['r'=>5,'k'=>2]); });
t('d2 type', fn()=>d2('x'));
t('d2 short', fn()=>d2());
t('d2 hole', fn()=>d2(...['b'=>1]));
t('DC new', fn()=>(new DC(a:5))->a);
t('DC new spread', fn()=>(new DC(...['a'=>5]))->a);
t('DC s', fn()=>DC::s(b:1,a:2));
t('DC s hole', fn()=>DC::s(b:1));
t('DC s fcc static', fn()=>(DC::mk())(...['b'=>1,'a'=>3]));
t('DC inv', fn()=>(@new DC)(4));
t('DC inv cufa', fn()=>call_user_func_array(@new DC,['x'=>4]));
t('DC m fc', fn()=>Closure::fromCallable([@new DC,'m'])(...['a'=>4]));
t('DC m map', fn()=>array_map([@new DC,'m'],[1,2]));
t('silenced', fn()=>@d0());
