<?php
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } }
function id(...$a){ return $a[0]??null; }
function thr(...$a){ throw new LogicException('l'); }
echo "#1 "; try { foreach([1,2] as $b){ id(new D('t'), match(true){ true => thr() }); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#2 "; try { id(new D('u'), match(true){ true => thr() }); } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#3 "; try { foreach([1,2] as $b){ id(new D('v'), thr()); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#4 end\n";
