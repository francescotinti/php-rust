<?php
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } function m(...$a){ return $this; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ echo '~',$this->t; } }
function id(...$a){ return $a[0]??null; }
function thr(){ throw new LogicException('l'); }
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x); } echo '|',is_object($r)?'obj':var_export($r,true),"\n"; }
set_error_handler(function($n,$s){ echo '[',substr($s,0,22),']'; return true; });
class P { private $v='pv'; function im(){ return 'im'; } static function sm(){ return 'sm'; } function mk(){ return $this->im(...); } }
class Q extends P {}
t(1,function(){ $c=static fn()=>1; $r=$c->bindTo(new D('1')); echo 'a'; return $r; });
t(2,function(){ $c=(new P)->mk(); $r=$c->bindTo(new D('2')); echo 'a'; return $r; });
t(3,function(){ $c=(new P)->mk(); $r=$c->bindTo(new Q); echo 'a'; return $r(); });
t(4,function(){ $c=P::sm(...); $r=$c->bindTo(new D('4')); echo 'a'; return $r; });
t(5,function(){ $c=fn()=>$this->v; $r=Closure::bind($c,new P,P::class); echo 'a'; return $r(); });
t(6,function(){ $c=function(){ return get_class($this); }; $r=$c->call(new D('6')); echo 'a'; return $r; });
t(7,function(){ $c=function(){ return 1; }; $r=$c->bindTo(new D('7'),'ArrayObject'); echo 'a'; return $r; });
t(8,function(){ $c=function(){ return 1; }; $r=Closure::bind($c,new D('8'),'Closure'); echo 'a'; return $r; });
t(9,function(){ $c=static function(){ return 1; }; foreach([1,2] as $i){ $r=$c->bindTo(new D('9'.$i)); echo 'i'; } return $r; });
t(10,function(){ $c=static function(){ return 1; }; $r=[$c->bindTo(new D('10a')), $c->bindTo(new D('10b'))]; echo 'a'; return count($r); });
t(11,function(){ $c=static function(){ return 1; }; $o=new D('11'); $r=$c->bindTo($o); echo 'a'; $o=null; echo 'b'; return $r; });
t(12,function(){ $c=static function(){ return 1; }; $r=$c->call(new D('12')); echo 'a'; return $r; });
t(13,function(){ $m=new ReflectionMethod('P','im'); $c=$m->getClosure(new Q); $r=$c->bindTo(new D('13')); echo 'a'; return $r; });
t(14,function(){ $c=Closure::fromCallable([new P,'im']); $r=$c->bindTo(null); echo 'a'; return $r; });
t(15,function(){ $c=static function(){ return 1; }; try { $r=$c->bindTo(new D('15')); echo 'a'; } finally { echo 'F'; } return $r; });
restore_error_handler(); set_error_handler(function($n,$s){ throw new ErrorException($s); });
t(16,function(){ $c=static function(){ return 1; }; try { $r=$c->bindTo(new D('16')); echo 'a'; } catch(ErrorException $x){ echo 'C'; } echo 'b'; return 1; });
t(17,function(){ $c=static function(){ return 1; }; foreach([1,2] as $i){ try { $r=$c->bindTo(new D('17'.$i)); echo 'a'; } catch(ErrorException $x){ echo 'C'; } } echo 'b'; return 1; });
t(18,function(){ $c=(new P)->mk(); foreach([1,2] as $i){ try { $r=$c->call(new D('18'.$i)); echo 'a'; } catch(ErrorException $x){ echo 'C'; } } echo 'b'; return 1; });
echo "#19 end\n";
