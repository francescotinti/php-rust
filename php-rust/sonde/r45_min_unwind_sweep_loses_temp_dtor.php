<?php
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } function m(...$a){ return $this; } }
function id(...$a){ return $a[0]??null; }
function thr(){ throw new LogicException('l'); }
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x); } echo '|',$r,"\n"; }
t(1,function(){ try { foreach([1,2] as $b){ (new D('t'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(2,function(){ try { foreach([1,2] as $b){ id(new D('t'), thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(3,function(){ try { foreach([1,2] as $b){ $r=[new D('p'), new D('q'), thr()]; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(4,function(){ try { (new D('t'))->m(thr()); } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(5,function(){ foreach([1,2] as $b){ try { (new D('t'.$b))->m(thr()); } catch(LogicException $x){ echo 'C'; } } echo 'a'; return 'E'; });
t(6,function(){ try { foreach([1,2] as $b){ $g=new D('guard'); $r=$g->m(new D('tmp'), thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(7,function(){ try { foreach([1,2] as $b){ $r=new D('n') instanceof D ? thr() : 0; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(8,function(){ try { foreach([1,2] as $b){ $r=id(new D('x')) . thr(); } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(9,function(){ try { foreach([1,2] as $b){ $r=new D(thr()); } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(10,function(){ try { foreach([1,2] as $b){ $r=match(true){ default => [new D('mm'), thr()] }; } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(11,function(){ try { foreach([1,2] as $b){ $r=id(...[new D('sp'), thr()]); } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(12,function(){ try { foreach([1,2] as $b){ $r=(function(){ return new D('ret'); })()->m(thr()); } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(13,function(){ try { foreach([1,2] as $b){ $r=(clone new D('cl'))->m(intdiv(1,0)); } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(14,function(){ try { foreach([1,2] as $b){ $r=(new D('und'))->m(nofunc()); } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(15,function(){ try { foreach([1,2] as $b){ try { $r=(new D('fin'))->m(thr()); } finally { echo 'F'; } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
echo "end\n";
