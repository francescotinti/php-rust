<?php
class D { public $p = ''; function __construct(...$x) { echo "D ctor\n"; } function __destruct() { echo "D dies\n"; } function m() { return $this; } }
function h() { throw new Exception("h"); }
function two($a, $b, $c) {}
$o = new D(1);
try { $o->p .= h(); } catch (Exception $e) { echo "caught\n"; }
try { $o->m(h()); } catch (Exception $e) { echo "caught\n"; }
try { two($o, $o, h()); } catch (Exception $e) { echo "caught\n"; }
try { $x = [$o, $o, h()]; } catch (Exception $e) { echo "caught\n"; }
try { new D($o, $o, h()); } catch (Exception $e) { echo "caught\n"; }
unset($o);
echo "end\n";
