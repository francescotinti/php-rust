<?php
function t($l,$f){ echo "#$l "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class A { public $v=1; function m(){return 'A.m';} static function s(){return 'A.s';} }
class B extends A {}
class K { public $p=5; function mk(){ return static function(){ return 1; }; } function __toString(){ $c=static function(){}; return 'ts:'.json_encode($c->bindTo($this)); } }
function sc(){ return static function(){ return 1; }; }
function mc(){ return (new A)->m(...); }
function g($x){ echo "g$x "; return $x; }
function w(){ return $GLOBALS['nope_'.__LINE__] ?? null; }

t(1, fn()=> [g(1), sc()->bindTo(new A), g(2)]);
t(2, fn()=> [g(1), mc()->bindTo(null), g(2)]);
t(3, fn()=> [$u1, sc()->bindTo(new A), $u2]);
t(4, fn()=> [$u1, mc()->bindTo(null), $u2]);
t(5, function(){ $a=[]; return [$a['k'], sc()->bindTo(new A), $a['j']]; });
t(6, function(){ $a=[]; return [$a['k'], mc()->bindTo(new stdClass), $a['j']]; });
t(7, function(){ $o=new stdClass; return [$o->nop, Closure::bind(sc(), new A), $o->nop2]; });
t(8, function(){ return ["abc" + 1 ?? 0]; });
t(9, function(){ return ["5 apples" + 1, sc()->bindTo(new A), "6 pears" + 1]; });
t(10, function(){ return ["5 apples" + 1, mc()->bindTo(null), "6 pears" + 1]; });
t(11, function(){ return [
   $u1,
   sc()->bindTo(
      new A
   ),
   $u2,
 ]; });
t(12, function(){ return [
   $u1,
   mc()
     ->bindTo(
      null
   ),
   $u2,
 ]; });
t(13, function(){ return Closure::bind(
    sc(),
    new A,
    $u3
  ); });
t(14, function(){ return sc()->bindTo(new A, $u3); });
t(15, function(){ return mc()->bindTo($u3); });
t(16, function(){ return mc()->bindTo($u3, $u4); });
t(17, function(){ return true || sc()->bindTo(new A); });
t(18, function(){ return false || sc()->bindTo(new A); });
t(19, function(){ return null ?? mc()->bindTo(null) ?? 'dflt'; });
t(20, function(){ return $u5 ?? sc()->bindTo(new A) ?? $u6; });
t(21, function(){ return $u5 ? 1 : (sc()->bindTo(new A) ? 2 : $u7); });
t(22, function(){ $x = "a{$u8}b" . json_encode(sc()->bindTo(new A)) . "c{$u9}"; return $x; });
t(23, function(){ echo "pre ", $u1, json_encode(sc()->bindTo(new A)), " post "; return 1; });
t(24, function(){ echo "pre ", $u1, json_encode(mc()->bindTo(null)), " post "; return 1; });
t(25, function(){ print "x" . json_encode(mc()->call(new stdClass)) . $u1; return 1; });
t(26, function(){ return array_map(fn($c)=> $c->bindTo(new A), [sc(), sc(), fn()=>1]) [2] instanceof Closure; });
t(27, function(){ $r=[]; foreach ([sc(), mc(), sc()] as $c) { $r[] = $c->bindTo(new B) === null; echo "."; } return $r; });
t(28, function(){ $a=[3,1,2]; usort($a, function($x,$y){ sc()->bindTo(new A); return $x<=>$y; }); return $a; });
t(29, function(){ $g=(function(){ yield sc()->bindTo(new A); yield mc()->bindTo(null); yield 3; })(); return iterator_to_array($g); });
t(30, function(){ return (string)new K; });
t(31, function(){ return "s:" . new K . $u1; });
t(32, function(){ return g(g(1) + (sc()->bindTo(new A) ?? 10) + g(2)); });
t(33, function(){ return @sc()->bindTo(new A); });
t(34, function(){ return [$u1, @sc()->bindTo(new A), $u2]; });
t(35, function(){ return [@$u1, mc()->bindTo(null), @$u2]; });
t(36, function(){ return @[$u1, mc()->bindTo(null), $u2]; });
t(37, function(){ $x = sc()->bindTo(new A); $y = $u1; return [$x,$y]; });
t(38, function(){ $x = $u1; $y = mc()->bindTo(null); $z = $u2; return 1; });
t(39, function(){ return [w(), Closure::bind(fn()=>1, null, 'ArrayObject'), w()]; });
t(40, function(){ return [(fn()=>1)->bindTo(null,'Closure'), $u1, (static fn()=>1)->bindTo(new A)]; });
t(41, function(){ $c = sc(); return [$c->bindTo(new A), $c->bindTo(new A), $u1, $c->bindTo(new A)]; });
t(42, function(){ static $n = 0; $n++; return [$n, mc()->bindTo(null), $u1]; });
t(43, function(){ return [error_get_last()['message'] ?? null]; });
t(44, function(){ @sc()->bindTo(new A); return error_get_last()['message'] ?? null; });
t(45, function(){ error_clear_last(); mc()->bindTo(null); return [error_get_last()['message'] ?? null, error_get_last()['line'] ?? null]; });
