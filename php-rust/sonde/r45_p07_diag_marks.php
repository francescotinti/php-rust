<?php
$O='';
function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage().($x->getPrevious()?'<'.get_class($x->getPrevious()):''); } unset($x); $f=null; echo $O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t,private $boom=false){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } }
class D { function __construct(public $t,public $boom=false){} function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } function m(...$a){ return $this; } }
function id(...$a){ return $a[0]??null; }
function thr($m='l'){ throw new LogicException($m); }
set_error_handler(function($no,$s,$f,$l){ e('[W'.$l.':'.substr($s,0,12).']'); return true; });
function r1(){ try { return $u; } finally { e('f'); } }
function r2(){ try { $x=$u; return 1; } catch(Throwable $t){ e('c'); } }
function y1(){ try { yield $u; yield 2; } finally { e('f'); } }
function tf(int $a){ try { return $a; } finally { e('t'); } }
t(1,function(){ return r1(); });
t(2,function(){ return r2(); });
t(3,function(){ foreach(y1() as $v){ e(var_export($v,true)); } return 'E'; });
t(4,function(){ return tf("5"); });
t(5,function(){ return @tf($u ?? "7") . @$a['k']; });
t(6,function(){ $r=@$a['k']; $z=$b['q']; return 'E'; });
t(7,function(){ try { @thr(); } catch(Exception $x){ e('C'); } $z=$b['q']; return 'E'; });
t(8,function(){ try { foreach([1,2] as $i){ @id($u1, thr()); } } catch(Exception $x){ e('C'); } $z=$b; return 'E'; });
t(9,function(){ try { foreach(new DI([1],'i') as $i){ $q=@$u1 . @thr(); } } catch(Exception $x){ e('C'); } $z=$b; return 'E'; });
t(10,function(){ $g=(function(){ $x=@$nope; yield 1; $y=$nope2; yield 2; })(); foreach($g as $v){ e($v); } return 'E'; });
t(11,function(){ $g=(function(){ try { foreach([1,2] as $i){ yield $u; } } finally { e('f'); } })(); foreach($g as $v){ e('v'); break; } $g=null; return 'E'; });
t(12,function(){ $f=function(){ foreach([1,2] as $i){ try { return $u; } finally { e('f'); } } }; return $f(); });
t(13,function(){ $f=function(){ foreach(new DI([1,2],'i') as $i){ try { $q=$u; thr(); } catch(Exception $x){ e('c'); return $w; } } }; return $f(); });
t(14,function(){ $f=function(){ foreach(new DI([1,2],'i') as $i){ try { $q="a"+1; } catch(TypeError $x){ e('c'); return $w; } } }; return $f(); });
t(15,function(){ $c=function(){ return 1; }; $r=@$c->bindTo(new D('b'),'ArrayObject'); return $r===null?'null':'cl'; });
t(16,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new D('b')); return $r===null?'null':'cl'; });
t(17,function(){ $s=0; foreach([1,2] as $i){ try { $s+=intdiv($i, $i-1) + $u; } catch(DivisionByZeroError $x){ e('Z'); } } return $s; });
t(18,function(){ $h=function(){ try { $a=[]; return $a['x'] . $u; } finally { e('f'); } }; return $h(); });
