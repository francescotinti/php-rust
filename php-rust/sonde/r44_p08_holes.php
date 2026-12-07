<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); echo is_string($r)?$r:json_encode($r); } catch(Throwable $x){ echo get_class($x),':',$x->getMessage(),'@',$x->getLine(); } echo "\n"; }

function h3($a,$b,$c=3){ return "$a$b$c"; }
function gh($a,$b){ yield $a; yield $b; }
function gv($a,...$r){ yield $a; yield from $r; }
class HK { function __construct(public $a, public $b=2){} function m($a,$b){ return "$a$b"; } static function s($a,$b){ return "$a$b"; } function gm($a,$b){ yield $a.$b; } function __call($n,$a){ return $n.json_encode($a); } }
t(1,fn()=>h3(b:2));
t(2,fn()=>h3(c:2,b:1));
t(3,fn()=>h3(1,c:5));
t(4,fn()=>iterator_to_array(gh(1)));
t(5,fn()=>iterator_to_array(gh(b:1)));
t(6,function(){ $g=gh(1); return 'made'; });
t(7,fn()=>iterator_to_array(gv()));
t(8,fn()=>iterator_to_array(gv(1,2,3)));
t(9,fn()=>new HK(b:5));
t(10,fn()=>(new HK(1))->m(b:5));
t(11,fn()=>HK::s(b:5));
t(12,fn()=>iterator_to_array((new HK(1))->gm(1)));
t(13,fn()=>iterator_to_array((new HK(1))->gm(b:1)));
t(14,fn()=>call_user_func_array('h3',['b'=>2]));
t(15,fn()=>call_user_func_array('h3',['c'=>2,'a'=>1]));
t(16,fn()=>call_user_func_array([new HK(1),'m'],['b'=>2]));
t(17,fn()=>call_user_func_array('gh',['b'=>2])->current());
t(18,function(){ try { h3(b:2); } catch(ArgumentCountError $e){ $t=$e->getTrace(); return [$e->getMessage(),$e->getLine()-__LINE__,$t[0]['function'],$t[0]['args']??null]; } });
t(19,function(){ try { foreach(gh(1) as $v){} } catch(ArgumentCountError $e){ return [$e->getMessage(),$e->getLine()>0,$e->getTrace()[0]['function']]; } });
t(20,function(){ try { foreach([1,2] as $v){ try { h3(c:$v); } finally { echo 'f'; } } } catch(ArgumentCountError $e){ return $e->getMessage(); } });
t(21,function(){ $o=''; foreach([1,2] as $v){ try { $o.=h3(...($v==1?['b'=>1]:['a'=>1,'b'=>2])); } catch(ArgumentCountError $e){ $o.='A'; continue; } finally { $o.='f'; } } return $o; });
t(22,function(){ $o=''; foreach([1,2] as $v){ foreach([3,4] as $w){ try { $o.=h3(b:$w); } catch(ArgumentCountError $e){ $o.='A'; continue 2; } finally { $o.='f'; } } } return $o; });
t(23,function(){ $f=function($x,$y){ return func_get_args(); }; try { return $f(...['y'=>1]); } catch(ArgumentCountError $e){ return $e->getMessage(); } });
t(24,function(){ $f=fn(int $x,int $y=0)=>$x+$y; try { return $f(...['y'=>1]); } catch(ArgumentCountError $e){ return $e->getMessage(); } });
t(25,function(){ $f=h3(...); try { return $f(...['c'=>1,'a'=>2]); } catch(ArgumentCountError $e){ return $e->getMessage(); } });
t(26,function(){ $o=''; $g=(function($a,$b){ try { yield $a; } finally { echo 'F'; } })(1); try { foreach($g as $v){ $o.=$v; } } catch(ArgumentCountError $e){ $o.='A'; } return $o; });
t(27,function(){ set_error_handler(function($n,$s){ echo "[$s]"; return true; }); try { return h3($u,c:1); } catch(ArgumentCountError $e){ return $e->getMessage(); } finally { restore_error_handler(); } });
t(28,function(){ $r=[]; foreach(['h3','gh'] as $fn){ try { $x=$fn(...['b'=>1]); $r[]=is_object($x)?iterator_to_array($x):$x; } catch(ArgumentCountError $e){ $r[]=$e->getMessage(); } } return $r; });
t(29,fn()=>(new HK(1))->zz(b:5,a:1));
t(30,fn()=>array_map(fn($a,$b)=>$a.$b,[1,2]));
