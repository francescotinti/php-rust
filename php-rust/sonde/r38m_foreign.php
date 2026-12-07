<?php
function t($l, $f) { static $n = 0; $n++; echo "#$n "; try { $r = json_encode($f()); echo "$l: $r\n"; } catch (\Throwable $e) { echo "$l: ", get_class($e), ': ', substr($e->getMessage(), 0, 34), '@', $e->getLine(), "\n"; } }
function w() { return "5 apples" + 1; }
function k() { try { $z = 1; } catch (Exception $e) { } return 'k'; }
function km($i) { try { $z = 1; } catch (Exception $e) { } return 'm' . $i; }
class K { function m() { try { return 'm'; } finally { } } static function s() { try { return 's'; } catch (Exception $e) { return 'x'; } } }
class TS { function __toString() { try { return 'ts'; } catch (Exception $e) { return 'x'; } } }
class G { function __get($n) { try { return 'g'; } catch (Exception $e) { return 'x'; } } }
class I { function __invoke() { try { return 'i'; } catch (Exception $e) { return 'x'; } } }
class C { public $v; function __construct() { try { $this->v = 'c'; } catch (Exception $e) { } } }
class D { function __destruct() { try { $a = 1; } catch (Exception $e) { echo '[d-caught]'; } } }
class A { function m() { return 1; } }
$GLOBALS['cl'] = function () { try { return 'cl'; } catch (Exception $e) { return 'x'; } };
function gen() { try { yield 'a'; yield 'b'; } catch (Exception $e) { yield 'x'; } }
function gs() { $g = (function () { try { $x = yield 1; yield 'got' . $x; } catch (Throwable $e) { yield 'GEN CAUGHT'; } })(); $g->current(); return $g->send('s'); }
function dt() { $d = new D; unset($d); return 'dt'; }
function outer() { return 'o' . k(); }
function bf() { return json_encode((new A)->m(...)->bindTo(null)); }
function tb() { try { return json_encode((static fn() => 1)->bindTo(new A)); } catch (ErrorException $e) { return 'TB CAUGHT'; } }
$modes = ['none' => null, 'echo' => function ($n, $s, $f, $l) { echo "[E$n:" . substr($s, 0, 22) . "@$l]"; return true; }, 'throw' => function ($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); },
  'false' => function ($n, $s, $f, $l) { echo "[h$n:" . substr($s, 0, 14) . "@$l]"; return false; }];
foreach ($modes as $mode => $h) {
  if ($h) set_error_handler($h);
  t("$mode.fn.concat", function () { return $u . k(); });
  t("$mode.fn.echo", function () { echo $u . k(); return 0; });
  t("$mode.fn.arr", function () { $x = [$u, k()]; return count($x); });
  t("$mode.fn.or", function () { $x = $u || k(); return $x; });
  t("$mode.fn.ifc", function () { if (!$u) { $x = k(); } return 1; });
  t("$mode.fn.prev_same_line", function () { $y = $u; $x = k(); return 1; });
  t("$mode.fn.prev_arith", function () { $y = "5 apples" + 1; $x = k(); return 1; });
  t("$mode.fn.prev_w", function () { $y = w(); $x = k(); return 1; });
  t("$mode.fn.in_try", function () { try { $x = $u . k(); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.fn.prev_then_try", function () { $y = w(); try { $x = k(); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.method.concat", function () { return $u . (new K)->m(); });
  t("$mode.method.echo", function () { echo $u . (new K)->m(); return 0; });
  t("$mode.method.arr", function () { $x = [$u, (new K)->m()]; return count($x); });
  t("$mode.method.or", function () { $x = $u || (new K)->m(); return $x; });
  t("$mode.method.ifc", function () { if (!$u) { $x = (new K)->m(); } return 1; });
  t("$mode.method.prev_same_line", function () { $y = $u; $x = (new K)->m(); return 1; });
  t("$mode.method.prev_arith", function () { $y = "5 apples" + 1; $x = (new K)->m(); return 1; });
  t("$mode.method.prev_w", function () { $y = w(); $x = (new K)->m(); return 1; });
  t("$mode.method.in_try", function () { try { $x = $u . (new K)->m(); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.method.prev_then_try", function () { $y = w(); try { $x = (new K)->m(); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.static.concat", function () { return $u . K::s(); });
  t("$mode.static.echo", function () { echo $u . K::s(); return 0; });
  t("$mode.static.arr", function () { $x = [$u, K::s()]; return count($x); });
  t("$mode.static.or", function () { $x = $u || K::s(); return $x; });
  t("$mode.static.ifc", function () { if (!$u) { $x = K::s(); } return 1; });
  t("$mode.static.prev_same_line", function () { $y = $u; $x = K::s(); return 1; });
  t("$mode.static.prev_arith", function () { $y = "5 apples" + 1; $x = K::s(); return 1; });
  t("$mode.static.prev_w", function () { $y = w(); $x = K::s(); return 1; });
  t("$mode.static.in_try", function () { try { $x = $u . K::s(); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.static.prev_then_try", function () { $y = w(); try { $x = K::s(); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.tostring.concat", function () { return $u . (new TS); });
  t("$mode.tostring.echo", function () { echo $u . (new TS); return 0; });
  t("$mode.tostring.arr", function () { $x = [$u, (new TS)]; return count($x); });
  t("$mode.tostring.or", function () { $x = $u || (new TS); return $x; });
  t("$mode.tostring.ifc", function () { if (!$u) { $x = (new TS); } return 1; });
  t("$mode.tostring.prev_same_line", function () { $y = $u; $x = (new TS); return 1; });
  t("$mode.tostring.prev_arith", function () { $y = "5 apples" + 1; $x = (new TS); return 1; });
  t("$mode.tostring.prev_w", function () { $y = w(); $x = (new TS); return 1; });
  t("$mode.tostring.in_try", function () { try { $x = $u . (new TS); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.tostring.prev_then_try", function () { $y = w(); try { $x = (new TS); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.get.concat", function () { return $u . (new G)->p; });
  t("$mode.get.echo", function () { echo $u . (new G)->p; return 0; });
  t("$mode.get.arr", function () { $x = [$u, (new G)->p]; return count($x); });
  t("$mode.get.or", function () { $x = $u || (new G)->p; return $x; });
  t("$mode.get.ifc", function () { if (!$u) { $x = (new G)->p; } return 1; });
  t("$mode.get.prev_same_line", function () { $y = $u; $x = (new G)->p; return 1; });
  t("$mode.get.prev_arith", function () { $y = "5 apples" + 1; $x = (new G)->p; return 1; });
  t("$mode.get.prev_w", function () { $y = w(); $x = (new G)->p; return 1; });
  t("$mode.get.in_try", function () { try { $x = $u . (new G)->p; } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.get.prev_then_try", function () { $y = w(); try { $x = (new G)->p; } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.invoke.concat", function () { return $u . (new I)(); });
  t("$mode.invoke.echo", function () { echo $u . (new I)(); return 0; });
  t("$mode.invoke.arr", function () { $x = [$u, (new I)()]; return count($x); });
  t("$mode.invoke.or", function () { $x = $u || (new I)(); return $x; });
  t("$mode.invoke.ifc", function () { if (!$u) { $x = (new I)(); } return 1; });
  t("$mode.invoke.prev_same_line", function () { $y = $u; $x = (new I)(); return 1; });
  t("$mode.invoke.prev_arith", function () { $y = "5 apples" + 1; $x = (new I)(); return 1; });
  t("$mode.invoke.prev_w", function () { $y = w(); $x = (new I)(); return 1; });
  t("$mode.invoke.in_try", function () { try { $x = $u . (new I)(); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.invoke.prev_then_try", function () { $y = w(); try { $x = (new I)(); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.closure.concat", function () { return $u . $GLOBALS["cl"](); });
  t("$mode.closure.echo", function () { echo $u . $GLOBALS["cl"](); return 0; });
  t("$mode.closure.arr", function () { $x = [$u, $GLOBALS["cl"]()]; return count($x); });
  t("$mode.closure.or", function () { $x = $u || $GLOBALS["cl"](); return $x; });
  t("$mode.closure.ifc", function () { if (!$u) { $x = $GLOBALS["cl"](); } return 1; });
  t("$mode.closure.prev_same_line", function () { $y = $u; $x = $GLOBALS["cl"](); return 1; });
  t("$mode.closure.prev_arith", function () { $y = "5 apples" + 1; $x = $GLOBALS["cl"](); return 1; });
  t("$mode.closure.prev_w", function () { $y = w(); $x = $GLOBALS["cl"](); return 1; });
  t("$mode.closure.in_try", function () { try { $x = $u . $GLOBALS["cl"](); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.closure.prev_then_try", function () { $y = w(); try { $x = $GLOBALS["cl"](); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.arrow.concat", function () { return $u . (fn() => k())(); });
  t("$mode.arrow.echo", function () { echo $u . (fn() => k())(); return 0; });
  t("$mode.arrow.arr", function () { $x = [$u, (fn() => k())()]; return count($x); });
  t("$mode.arrow.or", function () { $x = $u || (fn() => k())(); return $x; });
  t("$mode.arrow.ifc", function () { if (!$u) { $x = (fn() => k())(); } return 1; });
  t("$mode.arrow.prev_same_line", function () { $y = $u; $x = (fn() => k())(); return 1; });
  t("$mode.arrow.prev_arith", function () { $y = "5 apples" + 1; $x = (fn() => k())(); return 1; });
  t("$mode.arrow.prev_w", function () { $y = w(); $x = (fn() => k())(); return 1; });
  t("$mode.arrow.in_try", function () { try { $x = $u . (fn() => k())(); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.arrow.prev_then_try", function () { $y = w(); try { $x = (fn() => k())(); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.genstart.concat", function () { return $u . implode(",", iterator_to_array(gen())); });
  t("$mode.genstart.echo", function () { echo $u . implode(",", iterator_to_array(gen())); return 0; });
  t("$mode.genstart.arr", function () { $x = [$u, implode(",", iterator_to_array(gen()))]; return count($x); });
  t("$mode.genstart.or", function () { $x = $u || implode(",", iterator_to_array(gen())); return $x; });
  t("$mode.genstart.ifc", function () { if (!$u) { $x = implode(",", iterator_to_array(gen())); } return 1; });
  t("$mode.genstart.prev_same_line", function () { $y = $u; $x = implode(",", iterator_to_array(gen())); return 1; });
  t("$mode.genstart.prev_arith", function () { $y = "5 apples" + 1; $x = implode(",", iterator_to_array(gen())); return 1; });
  t("$mode.genstart.prev_w", function () { $y = w(); $x = implode(",", iterator_to_array(gen())); return 1; });
  t("$mode.genstart.in_try", function () { try { $x = $u . implode(",", iterator_to_array(gen())); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.genstart.prev_then_try", function () { $y = w(); try { $x = implode(",", iterator_to_array(gen())); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.gensend.concat", function () { return $u . gs(); });
  t("$mode.gensend.echo", function () { echo $u . gs(); return 0; });
  t("$mode.gensend.arr", function () { $x = [$u, gs()]; return count($x); });
  t("$mode.gensend.or", function () { $x = $u || gs(); return $x; });
  t("$mode.gensend.ifc", function () { if (!$u) { $x = gs(); } return 1; });
  t("$mode.gensend.prev_same_line", function () { $y = $u; $x = gs(); return 1; });
  t("$mode.gensend.prev_arith", function () { $y = "5 apples" + 1; $x = gs(); return 1; });
  t("$mode.gensend.prev_w", function () { $y = w(); $x = gs(); return 1; });
  t("$mode.gensend.in_try", function () { try { $x = $u . gs(); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.gensend.prev_then_try", function () { $y = w(); try { $x = gs(); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.dtor.concat", function () { return $u . dt(); });
  t("$mode.dtor.echo", function () { echo $u . dt(); return 0; });
  t("$mode.dtor.arr", function () { $x = [$u, dt()]; return count($x); });
  t("$mode.dtor.or", function () { $x = $u || dt(); return $x; });
  t("$mode.dtor.ifc", function () { if (!$u) { $x = dt(); } return 1; });
  t("$mode.dtor.prev_same_line", function () { $y = $u; $x = dt(); return 1; });
  t("$mode.dtor.prev_arith", function () { $y = "5 apples" + 1; $x = dt(); return 1; });
  t("$mode.dtor.prev_w", function () { $y = w(); $x = dt(); return 1; });
  t("$mode.dtor.in_try", function () { try { $x = $u . dt(); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.dtor.prev_then_try", function () { $y = w(); try { $x = dt(); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.ctor.concat", function () { return $u . (new C)->v; });
  t("$mode.ctor.echo", function () { echo $u . (new C)->v; return 0; });
  t("$mode.ctor.arr", function () { $x = [$u, (new C)->v]; return count($x); });
  t("$mode.ctor.or", function () { $x = $u || (new C)->v; return $x; });
  t("$mode.ctor.ifc", function () { if (!$u) { $x = (new C)->v; } return 1; });
  t("$mode.ctor.prev_same_line", function () { $y = $u; $x = (new C)->v; return 1; });
  t("$mode.ctor.prev_arith", function () { $y = "5 apples" + 1; $x = (new C)->v; return 1; });
  t("$mode.ctor.prev_w", function () { $y = w(); $x = (new C)->v; return 1; });
  t("$mode.ctor.in_try", function () { try { $x = $u . (new C)->v; } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.ctor.prev_then_try", function () { $y = w(); try { $x = (new C)->v; } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.nested.concat", function () { return $u . outer(); });
  t("$mode.nested.echo", function () { echo $u . outer(); return 0; });
  t("$mode.nested.arr", function () { $x = [$u, outer()]; return count($x); });
  t("$mode.nested.or", function () { $x = $u || outer(); return $x; });
  t("$mode.nested.ifc", function () { if (!$u) { $x = outer(); } return 1; });
  t("$mode.nested.prev_same_line", function () { $y = $u; $x = outer(); return 1; });
  t("$mode.nested.prev_arith", function () { $y = "5 apples" + 1; $x = outer(); return 1; });
  t("$mode.nested.prev_w", function () { $y = w(); $x = outer(); return 1; });
  t("$mode.nested.in_try", function () { try { $x = $u . outer(); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.nested.prev_then_try", function () { $y = w(); try { $x = outer(); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.bindfn.concat", function () { return $u . bf(); });
  t("$mode.bindfn.echo", function () { echo $u . bf(); return 0; });
  t("$mode.bindfn.arr", function () { $x = [$u, bf()]; return count($x); });
  t("$mode.bindfn.or", function () { $x = $u || bf(); return $x; });
  t("$mode.bindfn.ifc", function () { if (!$u) { $x = bf(); } return 1; });
  t("$mode.bindfn.prev_same_line", function () { $y = $u; $x = bf(); return 1; });
  t("$mode.bindfn.prev_arith", function () { $y = "5 apples" + 1; $x = bf(); return 1; });
  t("$mode.bindfn.prev_w", function () { $y = w(); $x = bf(); return 1; });
  t("$mode.bindfn.in_try", function () { try { $x = $u . bf(); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.bindfn.prev_then_try", function () { $y = w(); try { $x = bf(); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.trybind.concat", function () { return $u . tb(); });
  t("$mode.trybind.echo", function () { echo $u . tb(); return 0; });
  t("$mode.trybind.arr", function () { $x = [$u, tb()]; return count($x); });
  t("$mode.trybind.or", function () { $x = $u || tb(); return $x; });
  t("$mode.trybind.ifc", function () { if (!$u) { $x = tb(); } return 1; });
  t("$mode.trybind.prev_same_line", function () { $y = $u; $x = tb(); return 1; });
  t("$mode.trybind.prev_arith", function () { $y = "5 apples" + 1; $x = tb(); return 1; });
  t("$mode.trybind.prev_w", function () { $y = w(); $x = tb(); return 1; });
  t("$mode.trybind.in_try", function () { try { $x = $u . tb(); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.trybind.prev_then_try", function () { $y = w(); try { $x = tb(); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  t("$mode.map.concat", function () { return $u . implode(",", array_map("km", [1, 2])); });
  t("$mode.map.echo", function () { echo $u . implode(",", array_map("km", [1, 2])); return 0; });
  t("$mode.map.arr", function () { $x = [$u, implode(",", array_map("km", [1, 2]))]; return count($x); });
  t("$mode.map.or", function () { $x = $u || implode(",", array_map("km", [1, 2])); return $x; });
  t("$mode.map.ifc", function () { if (!$u) { $x = implode(",", array_map("km", [1, 2])); } return 1; });
  t("$mode.map.prev_same_line", function () { $y = $u; $x = implode(",", array_map("km", [1, 2])); return 1; });
  t("$mode.map.prev_arith", function () { $y = "5 apples" + 1; $x = implode(",", array_map("km", [1, 2])); return 1; });
  t("$mode.map.prev_w", function () { $y = w(); $x = implode(",", array_map("km", [1, 2])); return 1; });
  t("$mode.map.in_try", function () { try { $x = $u . implode(",", array_map("km", [1, 2])); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 14) . '@' . $e->getLine(); } return 1; });
  t("$mode.map.prev_then_try", function () { $y = w(); try { $x = implode(",", array_map("km", [1, 2])); } catch (ErrorException $e) { return 'CAUGHT'; } return 1; });
  if ($h) restore_error_handler();
}
