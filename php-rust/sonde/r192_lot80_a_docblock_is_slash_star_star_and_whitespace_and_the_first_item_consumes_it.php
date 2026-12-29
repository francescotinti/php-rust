<?php
/** d0 */
#[A]
function f1() {}
/*** nd */
function f2() {}
/**nd*/
function f3() {}
class K {
  /** p */ public $a = 2, $b, /** c */ $c = 1;
  /** s */ static protected $s, $t;
  /**?** nd */ public $q;
  /** k */ const A = 1, B = 2;
  /** m */ #[A] public static function m() {}
}
/** cl */
$c1 = function() {};
$c2 = /** ar */ fn() => 1;
$c3 = function() {};
foreach (['f1', 'f2', 'f3', $c1, $c2, $c3] as $f) { var_dump((new ReflectionFunction($f))->getDocComment()); }
foreach ((new ReflectionClass('K'))->getProperties() as $p) { echo $p->name, ' '; var_dump($p->getDocComment()); }
foreach ((new ReflectionClass('K'))->getReflectionConstants() as $k) { echo $k->name, ' '; var_dump($k->getDocComment()); }
var_dump((new ReflectionMethod('K', 'm'))->getDocComment());
