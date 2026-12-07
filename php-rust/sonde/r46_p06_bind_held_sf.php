<?php
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } function m(...$a){ return $this; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ echo '~',$this->t; } }
function id(...$a){ return $a[0]??null; }
function thr(...$a){ throw new LogicException('l'); }
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.substr($x->getMessage(),0,30); } unset($x); $f=null; echo '|',is_object($r)?'obj':var_export($r,true),"\n"; }
class P { private $v='pv'; public $held; function im(){ return 'im'; } static function sm(){ return 'sm'; } function mk(){ return $this->im(...); } function __destruct(){ if($this->held) echo '~P'; } }
class Q extends P {}
function mkc($d){ return static function() use($d){ return 1; }; }
function mkm($d){ $p=new P; $p->held=$d; return $p->mk(); }
set_error_handler(function($n,$s){ echo '[',substr($s,0,22),']'; return true; });

t(1,function(){ $r=mkc(new D('cap'))->bindTo(new D('1')); echo 'a'; return $r; });
t(2,function(){ $r=mkm(new D('cap'))->bindTo(new D('2')); echo 'a'; return $r; });
t(3,function(){ $r=Closure::bind(mkc(new D('cap')), new D('3')); echo 'a'; return $r; });
t(4,function(){ $r=mkc(new D('cap'))->call(new D('4')); echo 'a'; return $r; });
t(5,function(){ $r=mkm(new D('cap'))->call(new D('5')); echo 'a'; return $r; });
t(6,function(){ $r=mkm(new D('cap'))->call(new D('6'), new D('arg')); echo 'a'; return $r; });
t(7,function(){ $r=mkc(new D('cap'))->bindTo(new D('7'), id('P', new D('sc'))); echo 'a'; return $r; });
t(8,function(){ $o=new D('8'); $c=static function(){ return 1; }; $r=$c->bindTo($o); echo 'a'; unset($o); echo 'b'; return $r; });
t(9,function(){ $o=[new D('9')]; $c=static function(){ return 1; }; $r=$c->bindTo($o[0]); echo 'a'; $o=[]; echo 'b'; return $r; });
t(10,function(){ $h=new stdClass; $h->o=new D('10'); $c=static function(){ return 1; }; $r=$c->bindTo($h->o); echo 'a'; $h=null; echo 'b'; return $r; });
t(11,function(){ $o=new D('11'); $c=function(){ return 1; }; $c=$c->bindTo($o); $o=null; echo 'a'; $r=$c->bindTo(new D('n'),'ArrayObject'); echo 'b'; $c=null; echo 'c'; return $r; });
t(12,function(){ $c=static function(){ return 1; }; foreach([new D('12a'),new D('12b')] as $o){ $r=$c->bindTo($o); echo 'i'; } echo 'a'; $o=null; echo 'b'; return $r; });
t(13,function(){ $c=static function(){ return 1; }; try { return $c->bindTo(new D('13')); } finally { echo 'F'; } });
t(14,function(){ $c=static function(){ return 1; }; $g=(function() use($c){ yield $c->bindTo(new D('14')); echo 'g'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 1; });
t(15,function(){ $c=static function(){ return 1; }; $u=$undef . 'x'; $r=$c->bindTo(new D('15')); echo 'a'; return $r; });
t(16,function(){ $c=static function(){ return 1; }; $r=id($undef, $c->bindTo(new D('16'))); echo 'a'; return $r; });
t(17,function(){ $c=static function(){ return 1; }; $r=[$undef, $c->bindTo(new D('17')), 'k'=>1]; echo 'a'; return count($r); });
t(18,function(){ $c=static function(){ return 1; }; $r=@$c->bindTo(new D('18')); echo 'a'; return $r; });
t(19,function(){ $c=static function(){ return 1; }; $e=error_reporting(0); $r=$c->bindTo(new D('19')); echo 'a'; error_reporting($e); return $r; });
t(20,function(){ $c=function(){ return 1; }; $r=$c->bindTo(new D('20'),'Closure'); echo 'a'; return $r; });
t(21,function(){ $c=(new P)->mk(); $r=$c->bindTo(new P,'Q'); echo 'a'; return $r; });
t(22,function(){ $c=(new P)->mk(); $q=new Q; $q->held=new D('22'); $r=$c->bindTo($q,'D'); $q=null; echo 'a'; return $r; });
t(23,function(){ try { $r=Closure::bind('strlen', new D('23')); } catch(TypeError $x){ echo 'T'; } echo 'a'; return 1; });
t(24,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new D('24a')) ?? $c->bindTo(new D('24b')); echo 'a'; return $r; });
t(25,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new D('25a')) . id('x', new D('25t')); echo 'a'; return $r; });
t(26,function(){ $c=static function(){ return 1; }; $r=(new D('rcv'))->m($c->bindTo(new D('26'))); echo 'a'; $r=null; echo 'b'; return 1; });
t(27,function(){ $c=static function(){ return 1; }; $r=array_map(fn($o)=>$c->bindTo($o), [new D('27a'), new D('27b')]); echo 'a'; return count($r); });
t(28,function(){ $c=static function(){ return 1; }; $a=[new D('28a'), new D('28b')]; usort($a, function($x,$y) use($c){ $c->bindTo(new D('u')); return 0; }); echo 'a'; return count($a); });
t(29,function(){ $c=static function(){ return 1; }; $o=new class { function __destruct(){ echo '~anon'; $u=$undefd; } }; $r=$c->bindTo($o); $o=null; echo 'a'; return $r; });
t(30,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new class { function __destruct(){ echo '~an2'; throw new DomainException('dd'); } }); echo 'a'; return $r; });
t(31,function(){ $c=static function(){ return 1; }; try { $r=$c->bindTo(new class { function __destruct(){ echo '~an3'; throw new DomainException('dd'); } }); echo 'a'; } catch(DomainException $x){ echo 'C'; } echo 'b'; return 1; });
t(32,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new class { function __destruct(){ echo '~an4'; $c2=static function(){ return 2; }; $c2->bindTo(new D('in')); echo 'z'; } }); echo 'a'; return $r; });
echo "#33 end\n";
