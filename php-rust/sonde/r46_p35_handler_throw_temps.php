<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage().'@'.$x->getLine(); } echo '|',is_scalar($r)||$r===null?var_export($r,true):(is_array($r)?json_encode($r):gettype($r)),"\n"; }
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } }

function id(...$a){ return $a[0]??null; }
set_error_handler(function($n,$s,$f,$l){ throw new ErrorException(substr($s,0,20),0,$n,$f,$l); });
t(1,function(){ try { foreach([1,2] as $i){ (new D('t'.$i))->t . $ur; } } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(2,function(){ foreach([1,2] as $i){ try { $z=[new D('z'.$i), $us]; } catch(ErrorException $e){ echo 'C'; } finally { echo 'F'; } } echo 'a'; return 1; });
t(3,function(){ try { (new D('t'))->t . $ur; } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(4,function(){ try { $z=[new D('z'), $us]; } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(5,function(){ try { foreach([1,2] as $i){ id(new D('i'.$i), $ut); } } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(6,function(){ try { foreach([1,2] as $i){ $d=new D('d'.$i); echo $uq; } } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(7,function(){ try { foreach([1,2] as $i){ $z=(new D('m'.$i))->t . (1 <=> $a['k']); } } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(8,function(){ $a=[]; try { foreach([1,2] as $i){ $z=[new D('k'.$i), $a['nokey']]; } } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(9,function(){ $a=[]; try { foreach([1,2] as $i){ $z=id(new D('s'.$i), "x" + 1); } } catch(Throwable $e){ echo 'C'; } echo 'a'; return 1; });
t(10,function(){ $o=new stdClass; try { foreach([1,2] as $i){ $z=id(new D('p'.$i), $o->nope); } } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(11,function(){ try { foreach([1,2] as $i){ $z=id(new D('c'.$i), (string)[1]); } } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(12,function(){ try { foreach([1,2] as $i){ $z=id(new D('n'.$i), '8' . $uv); } } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(13,function(){ try { foreach([1,2] as $i){ $z=id(new D('g'.$i), trigger_error('x')); } } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(14,function(){ try { foreach(new ArrayIterator([1,2]) as $i){ foreach([3] as $j){ $z=[new D('y'.$i), $uw]; } } } catch(ErrorException $e){ echo 'C'; } echo 'a'; return 1; });
t(15,function(){ $g=(function(){ try { foreach([1,2] as $i){ $z=[new D('q'.$i), $ux]; yield 1; } } catch(ErrorException $e){ echo 'C'; } echo 'a'; })(); foreach($g as $v){ echo 'v'; } return 1; });
echo "#16 end\n";
