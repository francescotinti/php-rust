<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
function f($a,$b=2,$c=3){return "f:$a:$b:$c";}
function v($a,...$r){return json_encode([$a,$r]);}
function tv(int $a,int ...$r){return json_encode([$a,$r]);}
class P0{protected function pm($a,$b=2){return "P0pm:$a:$b";} function m($a,$b=2){return "P0m:$a:$b";} static function s($a,$b=2){return static::class.":s:$a:$b";}}
class C extends P0{
 private function priv($a,$b=2){return "priv:$a:$b";}
 function m($a,$b=2){return "Cm:$a:$b";}
 function in1(){return call_user_func_array([$this,'priv'],['b'=>5,'a'=>6]);}
 function in2(){return call_user_func_array([$this,'pm'],['b'=>5,'a'=>6]);}
 function in3(){return call_user_func_array('parent::m',['b'=>5,'a'=>6]);}
 function in4(){return call_user_func_array([$this,'parent::m'],['b'=>5,'a'=>6]);}
 function in5(){return call_user_func_array('self::priv',['b'=>5,'a'=>6]);}
 function in6(){return call_user_func_array('static::s',['b'=>5,'a'=>6]);}
 function in7(){return call_user_func_array(['parent','s'],['b'=>5,'a'=>6]);}
 function in8(){$f=$this->priv(...);return $f(...['b'=>5,'a'=>6]);}
 function in9(){return call_user_func_array([$this,'nope'],['b'=>5,'a'=>6]);}
 function in10(){$f=[$this,'priv'];return $f(...['b'=>5,'a'=>6]);}
 function in11(){return call_user_func_array('C::m',['b'=>5,'a'=>6]);}
 function in12(){return call_user_func_array(['P0','m'],['b'=>5,'a'=>6]);}
 static function st(){return call_user_func_array([new static,'priv'],['b'=>1,'a'=>2]);}
}
class Mg{function __call($n,$a){return "call:$n:".json_encode($a);} static function __callStatic($n,$a){return "cs:$n:".json_encode($a);}}
enum E:string{case A='a'; static function mk($x,$y='y'){return "E:$x:$y";} function lab($p,$q='q'){return $this->value.":$p:$q";}}
t(fn()=>(new C)->in1());
t(fn()=>(new C)->in2());
t(fn()=>(new C)->in3());
t(fn()=>(new C)->in4());
t(fn()=>(new C)->in5());
t(fn()=>(new C)->in6());
t(fn()=>(new C)->in7());
t(fn()=>(new C)->in8());
t(fn()=>(new C)->in9());
t(fn()=>(new C)->in10());
t(fn()=>(new C)->in11());
t(fn()=>(new C)->in12());
t(fn()=>C::st());
t(fn()=>call_user_func_array([new C,'priv'],['b'=>5,'a'=>6]));
t(fn()=>call_user_func_array([new C,'pm'],['b'=>5,'a'=>6]));
t(fn()=>call_user_func_array('C::priv',['a'=>6]));
t(fn()=>call_user_func_array('C::s',['b'=>5,'a'=>6]));
t(fn()=>call_user_func_array(['C','s'],['b'=>5,'a'=>6]));
t(fn()=>call_user_func_array([new C,'s'],['b'=>5,'a'=>6]));
t(fn()=>call_user_func_array(['C','m'],['b'=>5,'a'=>6]));
t(fn()=>call_user_func_array([new Mg,'zap'],['b'=>5,'a'=>6]));
t(fn()=>call_user_func_array([new Mg,'zap'],[1,'a'=>6]));
t(fn()=>call_user_func_array('Mg::zap',['b'=>5,'a'=>6]));
t(fn()=>call_user_func_array(['Mg','zap'],[9,'a'=>6]));
t(fn()=>call_user_func_array('E::mk',['y'=>5,'x'=>6]));
t(fn()=>call_user_func_array([E::A,'lab'],['q'=>5,'p'=>6]));
t(fn()=>call_user_func_array([E::class,'from'],['value'=>'a'])->name);
t(fn()=>call_user_func_array('E::tryFrom',['value'=>'zz']));
t(fn()=>call_user_func_array('tv',[1,2,'k'=>3]));
t(fn()=>call_user_func_array('tv',[1,2,'k'=>'x']));
t(fn()=>call_user_func_array('tv',['a'=>1,'k'=>3,'j'=>4]));
t(fn()=>call_user_func_array('v',['k'=>3,'a'=>1]));
t(fn()=>call_user_func_array('v',['k'=>3]));
t(fn()=>call_user_func_array('f',['c'=>9,'a'=>1]));
t(fn()=>call_user_func_array('F',['C'=>9,'a'=>1]));
t(fn()=>call_user_func_array('\\f',['c'=>9,'a'=>1]));
t(fn()=>call_user_func_array('f',['1'=>9,'a'=>1]));
t(fn()=>call_user_func_array('f',['a'=>1,'5'=>9]));
t(fn()=>call_user_func_array('f',[5=>'x',9=>'y']));
t(fn()=>call_user_func_array('f',[''=>1]));
t(fn()=>call_user_func_array('nofn',['a'=>1]));
t(fn()=>call_user_func_array('C::nost',['a'=>1]));
t(fn()=>call_user_func_array([new C,'m','x'],['a'=>1]));
t(fn()=>call_user_func_array(5,['a'=>1]));
