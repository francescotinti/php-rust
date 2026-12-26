<?php
#[A]
#[B]
final
class X {
    #[A]
    public
    static
    function f() {}
    #[A]
    protected
    function g() {}
    #[A] public $p;
    #[A]
    const K = 1;
}
#[A]
function
fn1() {}
#[A]
interface I {}
#[A]
trait T {}
#[A]
enum E {}
$c = #[A]
  function() {};
$a = #[A]
  static fn() => 1;
$o = new #[A]
  class {};
foreach (['X','I','T','E'] as $n) { $r = new ReflectionClass($n); echo $n, ' ', $r->getStartLine(), '-', $r->getEndLine(), "\n"; }
echo 'f ', (new ReflectionMethod('X','f'))->getStartLine(), ' g ', (new ReflectionMethod('X','g'))->getStartLine(), ' fn1 ', (new ReflectionFunction('fn1'))->getStartLine(), ' c ', (new ReflectionFunction($c))->getStartLine(), ' a ', (new ReflectionFunction($a))->getStartLine(), ' anon ', (new ReflectionClass($o))->getStartLine(), "\n";
