<?php
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } function __toString(){ return land('s'); } }
function land(...$a){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return $a[0]??null; }
function plain(...$a){ try { throw new LogicException('l'); } catch(LogicException $e){ echo 'c'; } return $a[0]??null; }
echo "#1 "; array_map(fn($o)=>land(), [new D('t'), 5]); echo "a\n";
echo "#2 "; array_map(fn($o)=>plain(), [new D('t'), 5]); echo "a\n";
echo "#3 "; echo implode(',', [new D('t'), 'x', new D('u')]) === 's,x,s' ? 'ok' : 'no'; echo "a\n";
echo "#4 "; array_filter([new D('t'), 5], fn($o)=>land(1)); echo "a\n";
echo "#5 "; $a=[3, 1, 2]; usort($a, fn($x,$y)=>land(new D('t'.$x.$y)) ? $x<=>$y : 0); echo "a\n";
echo "#6 "; array_walk($a, fn($v,$k,$d)=>land(), new D('t')); echo "a\n";
echo "#7 "; call_user_func_array(fn(...$p)=>array_map('land', $p), [new D('t'), new D('u')]); echo "a\n";
echo "#8 "; echo sprintf('%s%s', new D('t'), new D('u')); echo "a\n";
echo "#9 "; array_reduce([1,2], fn($c,$i)=>land($c), new D('t')); echo "a\n";
echo "#10 "; foreach([1,2] as $k){ array_map(fn($o)=>land(), [new D('t'.$k), 5]); echo 'i'; } echo "a\n";
echo "#11 "; (function(){ array_map(fn($o)=>land(), [new D('lock'), 5]); echo 'r'; })(); echo "a\n";
echo "#12 end\n";
