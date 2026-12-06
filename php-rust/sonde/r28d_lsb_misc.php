<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

set_error_handler(function($no,$s,$f,$l){ echo "[eh $no $s]"; return true; });
class B{ 
  static function r(&$a,$b=1){ $a=static::class.'/B'; return 1; }
  #[\Deprecated("B old")] static function dp($a=1){ return 'B::dp'; }
  static function gen($a,$b=2){ yield static::class=>[$a,$b]; }
  static function v(int ...$r){ return [static::class,$r]; }
  static function ty(int $a, string $b='s'){ return [static::class,$a,$b]; }
  static function mk($m){ return match($m){ 'r'=>static::r(...), 'dp'=>static::dp(...), 'gen'=>static::gen(...), 'v'=>static::v(...), 'ty'=>static::ty(...), 'nm'=>static::nm(...), 'st'=>static::st(...), 'cnt'=>static::cnt(...) }; }
  static function nm($a=1){ return [static::class, self::class, get_called_class(), __CLASS__, __FUNCTION__, __METHOD__]; }
  static function st(){ static $n=0; return [static::class, ++$n]; }
  static function cnt(){ return [func_num_args(), func_get_args()]; }
  function imk($m){ return static::mk($m); }
}
class D extends B{
  static function r(&$x,$y=1){ $x=static::class.'/D'; return 2; }
  #[\Deprecated("D old")] static function dp($z=1){ return 'D::dp'; }
  static function gen($p,$q=2){ yield static::class=>['D',$p,$q]; }
  static function v(int ...$s){ return ['D',static::class,$s]; }
  static function ty(int|string $a, int|string $b=5){ return ['D',static::class,$a,$b]; }
}
class E extends D {}
foreach(['B','D','E'] as $c){
 t("$c r pos", function() use($c){ $v=0; $f=$c::mk('r'); $r=$f($v); return [$r,$v]; });
 t("$c r named", function() use($c){ $v=0; $f=$c::mk('r'); $r=$f(...[$c=='B'?'a':'x'=>&$v]); return [$r,$v]; });
 t("$c r cufa", function() use($c){ $v=0; $r=call_user_func_array($c::mk('r'),[&$v]); return [$r,$v]; });
 t("$c dp", fn()=>($c::mk('dp'))());
 t("$c dp named", fn()=>($c::mk('dp'))(...[$c=='B'?'a':'z'=>3]));
 t("$c dp array_map", fn()=>array_map($c::mk('dp'),[1]));
 t("$c gen", fn()=>iterator_to_array(($c::mk('gen'))(1)));
 t("$c gen short", fn()=>iterator_to_array(($c::mk('gen'))()));
 t("$c gen named", fn()=>iterator_to_array(($c::mk('gen'))(...[$c=='B'?'b':'q'=>7])));
 t("$c v", fn()=>($c::mk('v'))(1,'2',...['k'=>3]));
 t("$c v bad", fn()=>($c::mk('v'))(1,...['k'=>'x']));
 t("$c ty", fn()=>($c::mk('ty'))('5'));
 t("$c ty named", fn()=>($c::mk('ty'))(...['b'=>'6','a'=>'7']));
 t("$c ty bad", fn()=>($c::mk('ty'))('x','y'));
 t("$c nm", fn()=>($c::mk('nm'))());
 t("$c st", fn()=>[($c::mk('st'))(),($c::mk('st'))()]);
 t("$c cnt", fn()=>($c::mk('cnt'))(1,2,3));
 t("$c cnt named", fn()=>($c::mk('cnt'))(...['a'=>1]));
 t("$c inst nm", fn()=>((new $c)->imk('nm'))());
 t("$c refl dp", fn()=>(new ReflectionFunction($c::mk('dp')))->isDeprecated());
 t("$c refl attrs", fn()=>array_map(fn($a)=>$a->getArguments(),(new ReflectionFunction($c::mk('dp')))->getAttributes()));
 t("$c refl doc", fn()=>[(new ReflectionFunction($c::mk('ty')))->getNumberOfRequiredParameters(),(string)(new ReflectionFunction($c::mk('ty')))->getParameters()[0]->getType()]);
}
