<?php
class Foo { function __construct(public $v='bar'){} function __toString(){ echo '<ts>'; return $this->v; } }
class P { public $p = 'p'; public static $sp = 'sp'; public array $arr = ['x']; }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '=',json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(); } echo "|\n"; }
t(1,function(){ $s='a'; $s .= new Foo; return $s; });
t(2,function(){ $a=['a']; $a[0] .= new Foo; return $a; });
t(3,function(){ $o=new P; $o->p .= new Foo; return $o->p; });
t(4,function(){ P::$sp .= new Foo; return P::$sp; });
t(5,function(){ $s = new Foo('L'); $s .= 'x'; return $s; });
t(6,function(){ $a=['k'=>new Foo('L')]; $a['k'] .= new Foo('R'); return $a; });
t(7,function(){ $o=new P; $o->arr[0] .= new Foo; return $o->arr; });
t(8,function(){ global $g; $g='g'; $g .= new Foo; return $g; });
t(9,function(){ $s='a'; $r=&$s; $r .= new Foo; return $s; });
t(10,function(){ $a=[new Foo('1'), new Foo('2')]; foreach($a as &$v){ $v .= '!'; } unset($v); return $a; });
t(11,function(){ $s='a'; $s .= new Foo('1') . new Foo('2'); return $s; });
t(12,function(){ $o=new P; $o->p .= $o->p . new Foo; return $o->p; });
t(13,function(){ $x = ['a'=>['b'=>'c']]; $x['a']['b'] .= new Foo; return $x; });
t(14,function(){ static $st = 's'; $st .= new Foo; return $st; });
t(15,function(){ $s = 5; $s .= new Foo; return $s; });
t(16,function(){ $s = null; $s .= new Foo; return $s; });
t(17,function(){ $f = new Foo('a'); return $f <=> 'a'; });
t(18,function(){ $f = new Foo('a'); return [$f == 'a', 'a' == $f, $f == new Foo('a'), $f . '' === 'a']; });
t(19,function(){ return in_array('bar', [new Foo]); });
t(20,function(){ return str_replace('a', new Foo, 'aa') . strlen(new Foo) . implode(',', [new Foo, new Foo('z')]); });
