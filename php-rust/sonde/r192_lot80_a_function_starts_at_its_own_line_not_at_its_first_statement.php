<?php
function f1() {
  static $a = 1;
  return 1; }
enum E: int { case A = 1;
  public function em(): int {
    return 1; }
}
class K {
  #[A]
  public
  static
  function m1() { return 1; }
}
$c2 =
  fn($x)
  => $x;
$a = #[A]
  static fn() => 1;
function gen() {

  yield 1;
}
foreach (['f1', 'gen', $c2, $a] as $f) { $r = new ReflectionFunction($f); echo $r->getStartLine(), '-', $r->getEndLine(), "\n"; }
foreach ([['E', 'em'], ['K', 'm1']] as [$c, $m]) { $r = new ReflectionMethod($c, $m); echo $r->getStartLine(), '-', $r->getEndLine(), "\n"; }
$g = gen(); $rg = new ReflectionGenerator($g); echo $rg->getExecutingLine(), "\n"; $g->current(); echo $rg->getExecutingLine(), "\n";
