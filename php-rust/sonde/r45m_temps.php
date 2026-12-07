<?php
class D{ function __construct(public $t){} function __destruct(){ echo "~",$this->t; } function m($x=null){ return $this; } static function mk($t){ return new D($t); } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ echo '~',$this->t; } }
function thr($x=null){ throw new LogicException('x'); }
function id($x){ return $x; }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '|',$r; } catch(Throwable $e){ echo '|',get_class($e); } echo "\n"; }
t(1,function(){ try { (new D('t'))->m(thr()); } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(2,function(){ try { id(new D('t'))->m(thr()); } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(3,function(){ try { $x = [new D('t'), thr()]; } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(4,function(){ try { $x = new D('t'); thr(); } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(5,function(){ try { echo id(new D('t'))->t . thr(); } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(6,function(){ try { D::mk('t')->m(D::mk('u'))->m(thr()); } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(7,function(){ try { foreach([new D('t')] as $q){ thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(8,function(){ try { $f = function() { $l = new D('l'); thr(); }; $f(); } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(9,function(){ try { thr(new D('t')); } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(10,function(){ try { $a = ['k' => new D('t')]; unset($a); thr(D::mk('u')); } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(11,function(){ try { foreach([1,2] as $b){ (new D('t'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(12,function(){ try { foreach([1,2] as $b){ id(new D('t'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(13,function(){ try { foreach([1,2] as $b){ $x = [new D('t'), thr()]; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(14,function(){ try { foreach([1,2] as $b){ $x = new D('t'); thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(15,function(){ try { foreach([1,2] as $b){ echo id(new D('t'))->t . thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(16,function(){ try { foreach([1,2] as $b){ D::mk('t')->m(D::mk('u'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(17,function(){ try { foreach([1,2] as $b){ foreach([new D('t')] as $q){ thr(); } } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(18,function(){ try { foreach([1,2] as $b){ $f = function() { $l = new D('l'); thr(); }; $f(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(19,function(){ try { foreach([1,2] as $b){ thr(new D('t')); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(20,function(){ try { foreach([1,2] as $b){ $a = ['k' => new D('t')]; unset($a); thr(D::mk('u')); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(21,function(){ try { foreach(new DI([1,2],'i') as $b){ (new D('t'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(22,function(){ try { foreach(new DI([1,2],'i') as $b){ id(new D('t'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(23,function(){ try { foreach(new DI([1,2],'i') as $b){ $x = [new D('t'), thr()]; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(24,function(){ try { foreach(new DI([1,2],'i') as $b){ $x = new D('t'); thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(25,function(){ try { foreach(new DI([1,2],'i') as $b){ echo id(new D('t'))->t . thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(26,function(){ try { foreach(new DI([1,2],'i') as $b){ D::mk('t')->m(D::mk('u'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(27,function(){ try { foreach(new DI([1,2],'i') as $b){ foreach([new D('t')] as $q){ thr(); } } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(28,function(){ try { foreach(new DI([1,2],'i') as $b){ $f = function() { $l = new D('l'); thr(); }; $f(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(29,function(){ try { foreach(new DI([1,2],'i') as $b){ thr(new D('t')); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(30,function(){ try { foreach(new DI([1,2],'i') as $b){ $a = ['k' => new D('t')]; unset($a); thr(D::mk('u')); } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(31,function(){ foreach([1,2] as $o){ try { foreach(new DI([1,2],'i') as $b){ (new D('t'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; } return 'E'; });
t(32,function(){ foreach([1,2] as $o){ try { foreach(new DI([1,2],'i') as $b){ id(new D('t'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; } return 'E'; });
t(33,function(){ foreach([1,2] as $o){ try { foreach(new DI([1,2],'i') as $b){ $x = [new D('t'), thr()]; } } catch(LogicException $x){ echo 'C'; } echo 'a'; } return 'E'; });
t(34,function(){ foreach([1,2] as $o){ try { foreach(new DI([1,2],'i') as $b){ $x = new D('t'); thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; } return 'E'; });
t(35,function(){ foreach([1,2] as $o){ try { foreach(new DI([1,2],'i') as $b){ echo id(new D('t'))->t . thr(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; } return 'E'; });
t(36,function(){ foreach([1,2] as $o){ try { foreach(new DI([1,2],'i') as $b){ D::mk('t')->m(D::mk('u'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; } return 'E'; });
t(37,function(){ foreach([1,2] as $o){ try { foreach(new DI([1,2],'i') as $b){ foreach([new D('t')] as $q){ thr(); } } } catch(LogicException $x){ echo 'C'; } echo 'a'; } return 'E'; });
t(38,function(){ foreach([1,2] as $o){ try { foreach(new DI([1,2],'i') as $b){ $f = function() { $l = new D('l'); thr(); }; $f(); } } catch(LogicException $x){ echo 'C'; } echo 'a'; } return 'E'; });
t(39,function(){ foreach([1,2] as $o){ try { foreach(new DI([1,2],'i') as $b){ thr(new D('t')); } } catch(LogicException $x){ echo 'C'; } echo 'a'; } return 'E'; });
t(40,function(){ foreach([1,2] as $o){ try { foreach(new DI([1,2],'i') as $b){ $a = ['k' => new D('t')]; unset($a); thr(D::mk('u')); } } catch(LogicException $x){ echo 'C'; } echo 'a'; } return 'E'; });
t(41,function(){ try { foreach(new DI([1,2],'i') as $b){ (new D('t'))->m(thr()); } } finally { echo 'F'; } return 'E'; });
t(42,function(){ try { foreach(new DI([1,2],'i') as $b){ id(new D('t'))->m(thr()); } } finally { echo 'F'; } return 'E'; });
t(43,function(){ try { foreach(new DI([1,2],'i') as $b){ $x = [new D('t'), thr()]; } } finally { echo 'F'; } return 'E'; });
t(44,function(){ try { foreach(new DI([1,2],'i') as $b){ $x = new D('t'); thr(); } } finally { echo 'F'; } return 'E'; });
t(45,function(){ try { foreach(new DI([1,2],'i') as $b){ echo id(new D('t'))->t . thr(); } } finally { echo 'F'; } return 'E'; });
t(46,function(){ try { foreach(new DI([1,2],'i') as $b){ D::mk('t')->m(D::mk('u'))->m(thr()); } } finally { echo 'F'; } return 'E'; });
t(47,function(){ try { foreach(new DI([1,2],'i') as $b){ foreach([new D('t')] as $q){ thr(); } } } finally { echo 'F'; } return 'E'; });
t(48,function(){ try { foreach(new DI([1,2],'i') as $b){ $f = function() { $l = new D('l'); thr(); }; $f(); } } finally { echo 'F'; } return 'E'; });
t(49,function(){ try { foreach(new DI([1,2],'i') as $b){ thr(new D('t')); } } finally { echo 'F'; } return 'E'; });
t(50,function(){ try { foreach(new DI([1,2],'i') as $b){ $a = ['k' => new D('t')]; unset($a); thr(D::mk('u')); } } finally { echo 'F'; } return 'E'; });
t(51,function(){ try { try { foreach(new DI([1,2],'i') as $b){ (new D('t'))->m(thr()); } } finally { echo 'F'; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(52,function(){ try { try { foreach(new DI([1,2],'i') as $b){ id(new D('t'))->m(thr()); } } finally { echo 'F'; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(53,function(){ try { try { foreach(new DI([1,2],'i') as $b){ $x = [new D('t'), thr()]; } } finally { echo 'F'; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(54,function(){ try { try { foreach(new DI([1,2],'i') as $b){ $x = new D('t'); thr(); } } finally { echo 'F'; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(55,function(){ try { try { foreach(new DI([1,2],'i') as $b){ echo id(new D('t'))->t . thr(); } } finally { echo 'F'; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(56,function(){ try { try { foreach(new DI([1,2],'i') as $b){ D::mk('t')->m(D::mk('u'))->m(thr()); } } finally { echo 'F'; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(57,function(){ try { try { foreach(new DI([1,2],'i') as $b){ foreach([new D('t')] as $q){ thr(); } } } finally { echo 'F'; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(58,function(){ try { try { foreach(new DI([1,2],'i') as $b){ $f = function() { $l = new D('l'); thr(); }; $f(); } } finally { echo 'F'; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(59,function(){ try { try { foreach(new DI([1,2],'i') as $b){ thr(new D('t')); } } finally { echo 'F'; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(60,function(){ try { try { foreach(new DI([1,2],'i') as $b){ $a = ['k' => new D('t')]; unset($a); thr(D::mk('u')); } } finally { echo 'F'; } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(61,function(){ try { foreach(new DI([1,2],'i') as $b){ foreach(new DI([3],'j') as $c){ (new D('t'))->m(thr()); } } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(62,function(){ try { foreach(new DI([1,2],'i') as $b){ foreach(new DI([3],'j') as $c){ id(new D('t'))->m(thr()); } } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(63,function(){ try { foreach(new DI([1,2],'i') as $b){ foreach(new DI([3],'j') as $c){ $x = [new D('t'), thr()]; } } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(64,function(){ try { foreach(new DI([1,2],'i') as $b){ foreach(new DI([3],'j') as $c){ $x = new D('t'); thr(); } } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(65,function(){ try { foreach(new DI([1,2],'i') as $b){ foreach(new DI([3],'j') as $c){ echo id(new D('t'))->t . thr(); } } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(66,function(){ try { foreach(new DI([1,2],'i') as $b){ foreach(new DI([3],'j') as $c){ D::mk('t')->m(D::mk('u'))->m(thr()); } } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(67,function(){ try { foreach(new DI([1,2],'i') as $b){ foreach(new DI([3],'j') as $c){ foreach([new D('t')] as $q){ thr(); } } } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(68,function(){ try { foreach(new DI([1,2],'i') as $b){ foreach(new DI([3],'j') as $c){ $f = function() { $l = new D('l'); thr(); }; $f(); } } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(69,function(){ try { foreach(new DI([1,2],'i') as $b){ foreach(new DI([3],'j') as $c){ thr(new D('t')); } } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(70,function(){ try { foreach(new DI([1,2],'i') as $b){ foreach(new DI([3],'j') as $c){ $a = ['k' => new D('t')]; unset($a); thr(D::mk('u')); } } } catch(LogicException $x){ echo 'C'; } echo 'a'; return 'E'; });
t(71,function(){ $g = (function(){ try { foreach(new DI([1,2],'i') as $b){ (new D('t'))->m(thr()); yield 1; } } catch(LogicException $x){ echo 'C'; } echo 'a'; })(); foreach($g as $v){} return 'E'; });
t(72,function(){ $g = (function(){ try { foreach(new DI([1,2],'i') as $b){ id(new D('t'))->m(thr()); yield 1; } } catch(LogicException $x){ echo 'C'; } echo 'a'; })(); foreach($g as $v){} return 'E'; });
t(73,function(){ $g = (function(){ try { foreach(new DI([1,2],'i') as $b){ $x = [new D('t'), thr()]; yield 1; } } catch(LogicException $x){ echo 'C'; } echo 'a'; })(); foreach($g as $v){} return 'E'; });
t(74,function(){ $g = (function(){ try { foreach(new DI([1,2],'i') as $b){ $x = new D('t'); thr(); yield 1; } } catch(LogicException $x){ echo 'C'; } echo 'a'; })(); foreach($g as $v){} return 'E'; });
t(75,function(){ $g = (function(){ try { foreach(new DI([1,2],'i') as $b){ echo id(new D('t'))->t . thr(); yield 1; } } catch(LogicException $x){ echo 'C'; } echo 'a'; })(); foreach($g as $v){} return 'E'; });
t(76,function(){ $g = (function(){ try { foreach(new DI([1,2],'i') as $b){ D::mk('t')->m(D::mk('u'))->m(thr()); yield 1; } } catch(LogicException $x){ echo 'C'; } echo 'a'; })(); foreach($g as $v){} return 'E'; });
t(77,function(){ $g = (function(){ try { foreach(new DI([1,2],'i') as $b){ foreach([new D('t')] as $q){ thr(); } yield 1; } } catch(LogicException $x){ echo 'C'; } echo 'a'; })(); foreach($g as $v){} return 'E'; });
t(78,function(){ $g = (function(){ try { foreach(new DI([1,2],'i') as $b){ $f = function() { $l = new D('l'); thr(); }; $f(); yield 1; } } catch(LogicException $x){ echo 'C'; } echo 'a'; })(); foreach($g as $v){} return 'E'; });
t(79,function(){ $g = (function(){ try { foreach(new DI([1,2],'i') as $b){ thr(new D('t')); yield 1; } } catch(LogicException $x){ echo 'C'; } echo 'a'; })(); foreach($g as $v){} return 'E'; });
t(80,function(){ $g = (function(){ try { foreach(new DI([1,2],'i') as $b){ $a = ['k' => new D('t')]; unset($a); thr(D::mk('u')); yield 1; } } catch(LogicException $x){ echo 'C'; } echo 'a'; })(); foreach($g as $v){} return 'E'; });
echo "#81 "; try { foreach(new DI([1,2],'i') as $b){ (new D('t'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo "a\n"; unset($x,$b,$q,$f,$a);
echo "#82 "; try { foreach(new DI([1,2],'i') as $b){ id(new D('t'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo "a\n"; unset($x,$b,$q,$f,$a);
echo "#83 "; try { foreach(new DI([1,2],'i') as $b){ $x = [new D('t'), thr()]; } } catch(LogicException $x){ echo 'C'; } echo "a\n"; unset($x,$b,$q,$f,$a);
echo "#84 "; try { foreach(new DI([1,2],'i') as $b){ $x = new D('t'); thr(); } } catch(LogicException $x){ echo 'C'; } echo "a\n"; unset($x,$b,$q,$f,$a);
echo "#85 "; try { foreach(new DI([1,2],'i') as $b){ echo id(new D('t'))->t . thr(); } } catch(LogicException $x){ echo 'C'; } echo "a\n"; unset($x,$b,$q,$f,$a);
echo "#86 "; try { foreach(new DI([1,2],'i') as $b){ D::mk('t')->m(D::mk('u'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo "a\n"; unset($x,$b,$q,$f,$a);
echo "#87 "; try { foreach(new DI([1,2],'i') as $b){ foreach([new D('t')] as $q){ thr(); } } } catch(LogicException $x){ echo 'C'; } echo "a\n"; unset($x,$b,$q,$f,$a);
echo "#88 "; try { foreach(new DI([1,2],'i') as $b){ $f = function() { $l = new D('l'); thr(); }; $f(); } } catch(LogicException $x){ echo 'C'; } echo "a\n"; unset($x,$b,$q,$f,$a);
echo "#89 "; try { foreach(new DI([1,2],'i') as $b){ thr(new D('t')); } } catch(LogicException $x){ echo 'C'; } echo "a\n"; unset($x,$b,$q,$f,$a);
echo "#90 "; try { foreach(new DI([1,2],'i') as $b){ $a = ['k' => new D('t')]; unset($a); thr(D::mk('u')); } } catch(LogicException $x){ echo 'C'; } echo "a\n"; unset($x,$b,$q,$f,$a);
