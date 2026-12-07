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
function h3($a,$b,$c=3){ return "$a$b$c"; } function gh($a,$b){ yield $a; yield $b; } class K { function __construct(public $a, public $b=2){} function m($a,$b,$c=0){ return "$a$b$c"; } static function s($a,$b){ return "$a$b"; } function __call($n,$a){ return $n.json_encode($a); } }
function L($x){ return get_class($x).':'.$x->getMessage().'@'.$x->getLine(); }
t(1,function(){ try { return h3(b:2); } catch(Error $x){ return L($x); } });
t(2,function(){ try { return h3(1); } catch(Error $x){ return L($x); } });
t(3,function(){ try { return call_user_func_array('h3',['b'=>2]); } catch(Error $x){ return L($x); } });
t(4,function(){ try { $g=gh(1); foreach($g as $v) e($v); return 'n'; } catch(Error $x){ return L($x); } });
t(5,function(){ try { $g=gh(b:1); foreach($g as $v) e($v); return 'n'; } catch(Error $x){ return L($x); } });
t(6,function(){ try { return new K(b:5); } catch(Error $x){ return L($x); } });
t(7,function(){ try { return (new K(1))->m(c:5,a:1); } catch(Error $x){ return L($x); } });
t(8,function(){ try { return K::s(b:1); } catch(Error $x){ return L($x); } });
t(9,function(){ try { foreach([1,2] as $i){ id(new D('t'), h3(b:2)); } } catch(Error $x){ e('C'); } return 'E'; });
t(10,function(){ try { foreach(new DI([1,2],'i') as $i){ h3(b:new D('arg')); } } catch(Error $x){ e('C'); } return 'E'; });
t(11,function(){ try { foreach(new DI([1,2],'i') as $i){ foreach(gh(1) as $v){ e($v); } } } catch(Error $x){ e('C'); } return 'E'; });
t(12,function(){ try { iterator_to_array(gh(b:2)); } catch(Error $x){ return L($x); } });
t(13,function(){ try { return array_map('h3',[1,2]); } catch(Error $x){ return L($x); } });
t(14,function(){ $f=h3(...); try { return $f(...['c'=>1,'a'=>2]); } catch(Error $x){ return L($x); } });
t(15,function(){ $f=fn(int $a, $b)=>$a.$b; try { return $f(...['b'=>1]); } catch(Error $x){ return L($x); } });
t(16,function(){ try { return h3(...['b'=>1], ...['a'=>2]); } catch(Error $x){ return L($x); } });
t(17,function(){ try { return h3(...['b'=>1,'b2'=>3]); } catch(Error $x){ return L($x); } });
t(18,function(){ try { return (new K(1))->zz(1, x:2); } catch(Error $x){ return L($x); } });
t(19,function(){ #[\Deprecated("old")] function dep1($a,$b=1){ return $a.$b; } set_error_handler(function($n,$s){ e('[D:'.$s.']'); return true; }); try { return dep1(b:2, a:1).dep1(3); } finally { restore_error_handler(); } });
t(20,function(){ set_error_handler(function($n,$s){ e('[D:'.$s.']'); return true; }); try { foreach([1,2] as $i){ try { dep1(b:2); } catch(Error $x){ e('C'); } } } finally { restore_error_handler(); } return 'E'; });
t(21,function(){ function vv($a, ...$r){ return $a.json_encode($r).func_num_args(); } try { return vv(...['x'=>1,'a'=>2]).vv(1,2,3).vv(a:1); } catch(Error $x){ return L($x); } });
t(22,function(){ try { return vv(x:1); } catch(Error $x){ return L($x); } });
t(23,function(){ function o1($a=1,$b){ return $a.$b; } try { return o1(b:5); } catch(Error $x){ return L($x); } });
t(24,function(){ try { return o1(5); } catch(Error $x){ return L($x); } });
t(25,function(){ try { return Z1::from(value: 2)->name . Z1::tryFrom(...['value'=>9])?->name; } catch(Error $x){ return L($x); } });
enum Z1: int { case A=1; case B=2; }
