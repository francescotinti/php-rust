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
set_error_handler(function($n,$s){ throw new ErrorException(substr($s,0,20)); });

t(1,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new D('1')); echo 'a'; return $r; });
t(2,function(){ $r=mkc(new D('cap'))->bindTo(new D('2')); echo 'a'; return $r; });
t(3,function(){ $r=mkm(new D('cap'))->call(new D('3'), new D('arg')); echo 'a'; return $r; });
t(4,function(){ $c=static function(){ return 1; }; foreach([1,2] as $i){ $r=$c->bindTo(new D('4'.$i)); echo 'i'; } return $r; });
t(5,function(){ $c=static function(){ return 1; }; $r=[$c->bindTo(new D('5a')), $c->bindTo(new D('5b'))]; echo 'a'; return count($r); });
t(6,function(){ $c=static function(){ return 1; }; try { $r=$c->bindTo(new D('6')); echo 'a'; } catch(ErrorException $x){ echo 'C'; } finally { echo 'F'; } echo 'b'; return 1; });
t(7,function(){ $c=static function(){ return 1; }; $u=$undef.'x'; $r=$c->bindTo(new D('7')); echo 'a'; return $r; });
t(8,function(){ $c=static function(){ return 1; }; $r=id($undef, $c->bindTo(new D('8'))); echo 'a'; return $r; });
t(9,function(){ $c=static function(){ return 1; }; $r=@$c->bindTo(new D('9')); echo 'a'; return $r; });
t(10,function(){ $c=(new P)->mk(); $r=$c->bindTo(null); echo 'a'; return $r; });
t(11,function(){ $c=function(){ return 1; }; $r=Closure::bind($c,new D('11'),'ArrayObject'); echo 'a'; return $r; });
t(12,function(){ $c=static function(){ return 1; }; $o=new D('12'); $r=$c->bindTo($o); echo 'a'; $o=null; echo 'b'; return $r; });
t(13,function(){ $c=static function(){ return 1; }; try { foreach([new DI([1,2],'it')] as $z){ foreach($z as $q){ $c->bindTo(new D('13')); thr(); } } } catch(Throwable $x){ echo 'C'; } echo 'b'; return 1; });
t(14,function(){ $c=static function(){ return 1; }; $g=(function() use($c){ try { yield $c->bindTo(new D('14')); echo 'g'; } catch(ErrorException $x){ echo 'gc'; } yield 2; })(); foreach($g as $v){ echo 'v'; } return 1; });
t(15,function(){ $c=static function(){ return 1; }; ob_start(); $r=$c->bindTo(new D('15')); $s=ob_get_clean(); echo 'a',strlen($s)>0?'S':'-'; return $r; });
t(16,function(){ $c=static function(){ return 1; }; $r=$c->call(new D('16')); echo 'a'; return $r; });
echo "#17 end\n";
