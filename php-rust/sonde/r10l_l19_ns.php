<?php declare(strict_types=1);
namespace {
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
}
namespace { function gf($a,$b=2){return "gf:$a:$b";} function gt(int $a,string $b='b'){return "gt:$a:$b";} function gbr(&$a,$b=1){$a++;return $a;} }
namespace N { function nf($a,$b=2){return "nf:$a:$b";} function strrev($string){return "my:".\strrev($string);}
 class C{ static function s($a,$b=2){return "N.C.s:$a:$b";} function m($a,$b=2){return "N.C.m:$a:$b";} }
 function run($i){ switch($i){
  case 1: return gf(...['a'=>1,'b'=>5]);
  case 2: return gf(...['b'=>5,'a'=>1]);
  case 3: return nf(...['b'=>5,'a'=>1]);
  case 4: return strlen(...['string'=>'abc']);
  case 5: return strrev(...['string'=>'abc']);
  case 6: return \strrev(...['string'=>'abc']);
  case 7: return str_replace(...['subject'=>'abc','search'=>'b','replace'=>'X']);
  case 8: return implode(...['array'=>[1,2],'separator'=>'-']);
  case 9: return gt(...['a'=>1]);
  case 10: return gt(...['a'=>'1']);
  case 11: return undefined_fn(...['a'=>1]);
  case 12: return gf(...['a'=>1],...[7]);
  case 13: return gf(...['z'=>1]);
  case 14: return in_array(...['needle'=>1,'haystack'=>[1]]);
  case 15: return \call_user_func_array('N\\nf',['b'=>1,'a'=>2]);
  case 16: return call_user_func_array('nf',['b'=>1,'a'=>2]);
  case 17: return call_user_func_array(__NAMESPACE__.'\\C::s',['b'=>1,'a'=>2]);
  case 18: return call_user_func_array([new C,'m'],['b'=>1,'a'=>2]);
  case 19: return call_user_func_array('\\N\\nf',['a'=>2]);
  case 20: return call_user_func_array('N\\strrev',['string'=>'ab']);
  case 21: return call_user_func_array('strrev',['string'=>'ab']);
  case 22: $f='N\\nf'; return $f(...['b'=>1,'a'=>2]);
  case 23: $f=nf(...); return $f(...['b'=>1,'a'=>2]);
  case 24: $f=strrev(...); return $f(...['string'=>'ab']);
  case 25: $f=strlen(...); return $f(...['string'=>'ab']);
  case 26: $x=1; $r=\call_user_func_array('gbr',['a'=>&$x]); return [$r,$x];
  case 27: return max(...['a'=>1,'b'=>3]);
  case 28: return array_merge(...['a'=>[1],'b'=>[2]]);
  case 29: return sprintf(...['format'=>'%s','values'=>'v']);
  case 30: return count(...['value'=>[1,2]]);
  case 31: return json_encode(...['flags'=>0,'value'=>[1]]);
  case 32: return substr(...['abcdef','length'=>2,'offset'=>1]);
  case 33: eval('namespace N; function late($a,$b=1){return "late:$a:$b";}'); return late(...['b'=>2,'a'=>1]);
  case 34: return \call_user_func_array('N\\late',['b'=>3,'a'=>1]);
  case 35: return array_map(...['callback'=>fn($x)=>$x+1,'array'=>[1,2]]);
  case 36: return GF(...['b'=>5,'a'=>1]);
 } }
}
namespace { for($i=1;$i<=36;$i++){ t(fn()=>\N\run($i)); } }
