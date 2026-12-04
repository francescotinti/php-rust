<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
function f($a,$b=2,$c=3){return "f:$a:$b:$c";}
function v(...$r){return $r;}
function gen(){yield 'b'=>5;yield 'a'=>6;}
function gen2(){yield 1;yield 2;}
function rf(&$a,$b=1){$a.='!';return $a;}
class M{function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];} function m($a,$b=2){return "m:$a:$b";} function __invoke($a,$b=2){return "i:$a:$b";} function r(&$a,$b=1){$a.='!';return $a;} static function sr(&$a,$b=1){$a.='!';return $a;}}
t(function(){$g='f';return $g(...['a'=>1],...['c'=>2]);});
t(function(){$g='f';return $g(...['a'=>1],...[2]);});
t(function(){$g='f';return $g(...[1],...['c'=>2]);});
t(function(){$g='f';return $g(1,...['b'=>5],...['c'=>2]);});
t(function(){$g='f';return $g(1,...['a'=>5]);});
t(function(){$g='f';return $g(...['a'=>1,'a2'=>2]);});
t(function(){$g='f';return $g(...gen());});
t(function(){$g='f';return $g(...new ArrayIterator(['b'=>5,'a'=>6]));});
t(function(){$g='f';return $g(...gen2());});
t(function(){$g='v';return $g(...gen());});
t(function(){$g='v';return $g(...['x'=>1,'y'=>2]);});
t(function(){$g='v';return $g(1,...['x'=>1],...['y'=>2]);});
t(function(){$g='v';return $g(...[1,2],...['x'=>1]);});
t(function(){$g='v';return $g(...[]);});
t(function(){$g='f';return $g(...[]);});
t(function(){$g='f';return $g(...['b'=>1]);});
t(function(){$g='f';return $g(...'str');});
t(function(){$g='f';return $g(...null);});
t(function(){$o=new M;$m='zz';return $o->$m(...['b'=>5,'a'=>6]);});
t(function(){$o=new M;return $o->zz(...['b'=>5,'a'=>6]);});
t(function(){$m='zz';return M::$m(...['b'=>5,'a'=>6]);});
t(function(){return M::zz(...['b'=>5,'a'=>6]);});
t(function(){$o=new M;$m='m';return $o->$m(...['b'=>5,'a'=>6]);});
t(function(){$o=new M;return $o(...['b'=>5,'a'=>6]);});
t(function(){$c=[new M,'m'];return $c(...['b'=>5,'a'=>6]);});
t(function(){$c=[new M,'zz'];return $c(...['b'=>5,'a'=>6]);});
t(function(){$c=['M','zz'];return $c(...['b'=>5,'a'=>6]);});
t(function(){$c='M::zz';return $c(...['b'=>5,'a'=>6]);});
t(function(){$a=['k'=>['b'=>5,'a'=>6]];$g='f';return $g(...$a['k']);});
t(function(){$g=fn()=>'f';return $g()(...['b'=>5,'a'=>6]);});
t(function(){$arr=['b'=>5,'a'=>6];$g='f';$r=$g(...$arr);return [$r,$arr];});
t(function(){$x='q';$r=call_user_func_array([new M,'r'],['a'=>$x]);return [$r,$x];});
t(function(){$x='q';$r=call_user_func_array('M::sr',['a'=>$x]);return [$r,$x];});
t(function(){$x='q';$r=call_user_func_array(fn(&$a)=>$a.='!',['a'=>$x]);return [$r,$x];});
t(function(){$x='q';$r=call_user_func_array('rf',['b'=>1,'a'=>$x]);return [$r,$x];});
t(function(){$x='q';$r=call_user_func_array('rf',[$x,'b'=>1]);return [$r,$x];});
t(function(){$x='q';$r=call_user_func_array('rf',['a'=>'lit']);return [$r,$x];});
t(function(){$x='q';$r=call_user_func('rf',$x);return [$r,$x];});
t(function(){$x=[2,1];$r=call_user_func_array(function(array &$a,$f=0){sort($a);return $a;},['f'=>1,'a'=>$x]);return [$r,$x];});
