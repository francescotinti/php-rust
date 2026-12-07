<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage().'@'.$x->getLine(); } echo '|',is_scalar($r)||$r===null?var_export($r,true):(is_array($r)?json_encode($r):gettype($r)),"\n"; }
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } }

function f3($a,$b,$c=3){ return "$a$b$c"; }
function gen($a,$b,$c=3){ echo 'B'; yield $a; yield $b; return $c; }
function tg(int $a, string $b, D ...$r){ yield $a; }
class M { function __construct(public $a, public $b=2, public $c=3){ echo 'K'; } function m($a,$b,$c=3){ return "$a$b$c"; } static function s($a,$b,$c=3){ return "$a$b$c"; } function g($a,$b){ yield $a; yield $b; } function __call($n,$a){ return $n.json_encode($a); } static function sg($a,$b){ try { yield $a; } finally { echo 'F'; } } function __destruct(){ echo '~M'; } }
set_error_handler(function($n,$s,$f,$l){ echo '[',substr($s,0,30),'@',$l,']'; return true; });
t(1,fn()=>f3(c:1, a:new D('a')));
t(2,fn()=>f3(b:new D('b'), c:[$u1]));
t(3,fn()=>iterator_to_array(gen(1)));
t(4,function(){ $g=gen(b:2); echo 'x'; return iterator_to_array($g); });
t(5,function(){ $g=gen(new D('g1')); echo 'x'; foreach($g as $v){ echo 'v'; } return 1; });
t(6,function(){ foreach([1,2] as $i){ try { foreach(gen(new D('g'.$i)) as $v){ echo 'v'; } } catch(ArgumentCountError $e){ echo 'C',$e->getLine()>0?'+':'0'; } } return 1; });
t(7,function(){ try { foreach(new ArrayIterator([1]) as $z){ foreach((new M(1))->g(new D('ga')) as $v){ echo 'v'; } } } catch(ArgumentCountError $e){ echo 'C'; } echo 'a'; return 1; });
t(8,function(){ try { foreach([1] as $z){ $r=M::s(c:1, a:new D('sa')); } } catch(ArgumentCountError $e){ echo 'C'; } echo 'a'; return 1; });
t(9,function(){ try { foreach([1] as $z){ $r=(new M(1))->m(b:new D('mb')); } } catch(ArgumentCountError $e){ echo 'C'; } echo 'a'; return 1; });
t(10,function(){ try { foreach([1] as $z){ $r=new M(b:new D('nb')); } } catch(ArgumentCountError $e){ echo 'C'; } echo 'a'; return 1; });
t(11,function(){ try { foreach([1] as $z){ $r=call_user_func_array('f3',['c'=>new D('cc'),'a'=>1]); } } catch(ArgumentCountError $e){ echo 'C'; } echo 'a'; return 1; });
t(12,function(){ try { foreach([1] as $z){ $f='f3'; $r=$f(...['c'=>new D('dc'),'b'=>1]); } } catch(ArgumentCountError $e){ echo 'C'; } echo 'a'; return 1; });
t(13,function(){ try { foreach([1] as $z){ $r=iterator_to_array(M::sg(new D('sg'))); } } catch(ArgumentCountError $e){ echo 'C'; } echo 'a'; return 1; });
t(14,function(){ try { foreach([1] as $z){ $r=array_map('f3',[new D('am')]); } } catch(ArgumentCountError $e){ echo 'C'; } echo 'a'; return 1; });
t(15,function(){ try { foreach([1] as $z){ $c=f3(...); $r=$c(new D('fc')); } } catch(ArgumentCountError $e){ echo 'C'; } echo 'a'; return 1; });
t(16,function(){ try { foreach([1] as $z){ $r=tg('x', new D('ty')); foreach($r as $q){} } } catch(TypeError $e){ echo 'C'; } echo 'a'; return 1; });
t(17,function(){ try { foreach([1] as $z){ $r=tg(1, 'b', new D('v1'), 5); foreach($r as $q){} } } catch(TypeError $e){ echo 'C'; } echo 'a'; return 1; });
t(18,function(){ $h=function($a,$b){ return func_get_args(); }; try { foreach([1] as $z){ $r=$h(new D('h1')); } } catch(ArgumentCountError $e){ echo 'C',count($e->getTrace()[0]['args']??[]); $e=null; echo 'n'; } echo 'a'; return 1; });
t(19,function(){ try { foreach([1] as $z){ $r=f3(b:new D('tr')); } } catch(ArgumentCountError $e){ echo 'C',count($e->getTrace()[0]['args']??[]),$e->getTrace()[0]['function']; $e=null; echo 'n'; } echo 'a'; return 1; });
t(20,function(){ try { $r=f3(b:$und, c:new D('uc')); } catch(ArgumentCountError $e){ echo 'C'; } echo 'a'; return 1; });
t(21,function(){ try { foreach([1] as $z){ $r=(new M(1))->zz(b:new D('zb'), a:1); } } catch(Error $e){ echo 'C'; } echo 'a'; return $r; });
t(22,function(){ $g=gen(c:5, a:1); try { foreach($g as $v){ echo $v; } } catch(ArgumentCountError $e){ echo 'C@',$e->getLine()>30?'call':'decl'; } return 1; });
t(23,function(){ try { $g=(function($a,$b){ try { yield $a; } finally { echo 'F'; } })(new D('cg')); foreach($g as $v){ echo 'v'; } } catch(ArgumentCountError $e){ echo 'C'; } echo 'a'; return 1; });
t(24,function(){ try { $g=(static fn($a,$b)=>yield $a)(new D('ag')); foreach($g as $v){ echo 'v'; } } catch(ArgumentCountError $e){ echo 'C'; } echo 'a'; return 1; });
t(25,function(){ $r=[]; foreach([1,2] as $i){ try { $r[]=f3($i, c:new D('l'.$i)); } catch(ArgumentCountError $e){ echo 'C'; } finally { echo 'F'; } } echo 'a'; return count($r); });
echo "#26 end\n";
