<?php
function tt(int $x) { try { return $x; } catch (LogicException $e) { return 'c'; } }
function tn(?int $a, int $b, $c = null) { try { return $b; } finally { } }
function k() { try { $z = 1; } catch (Exception $e) { } return 'k'; }
function w() { return "5 apples" + 1; }
class L { static $mode = 'none'; static $log = []; }
function h($n, $s, $f, $l) { $tag = substr($s, 0, 22) . '@' . $l; if (L::$mode === 'echo') { echo "[$tag]"; return true; } if (L::$mode === 'throw') { throw new ErrorException($s, 0, $n, $f, $l); } L::$log[] = $tag; return L::$mode !== 'false'; }
function t($l, $f) { L::$log = []; echo "#$l "; try { echo json_encode($f()); } catch (Throwable $e) { echo get_class($e), ':', substr($e->getMessage(), 0, 30), '@', $e->getLine(); } echo ' | ', implode(';', L::$log), "\n"; }
L::$mode = 'none'; restore_error_handler();
t(1, function() { $o = new stdClass; try { @tn(null, 1.5, $o->np); } catch (TypeError $e) { } return k(); });
t(2, function() { $o = new stdClass; try { @tt($u); } catch (TypeError $e) { }
  $a = 1;
  $b = 2;
  return $o->np; });
t(3, function() { try { @tt('x' . $u); } catch (TypeError $e) { } return w(); });
t(4, function() { try { $x = @tt($u . 'z'); } catch (TypeError $e) { } $y = $u2; return k(); });
t(5, function() { $r = @tt(1.5); return [$r, $u, k()]; });
t(6, function() { try { @thrower($u, 1.5); } catch (Error $e) { } return tt(2.5); });
t(7, function() { $x = @$u; $y = @$a['k']; return tt(1.5) . k(); });
t(8, function() { try { @tt(new stdClass); } catch (TypeError $e) { } return $u . k(); });
t(9, function() { try { $q = @(w() . tt('zz')); } catch (TypeError $e) { } return w(); });
t(10, function() { try { try { @tt($u); } finally { $z = $u3; } } catch (TypeError $e) { } return k(); });
L::$mode = 'log'; set_error_handler('h');
t(11, function() { $o = new stdClass; try { @tn(null, 1.5, $o->np); } catch (TypeError $e) { } return k(); });
t(12, function() { $o = new stdClass; try { @tt($u); } catch (TypeError $e) { }
  $a = 1;
  $b = 2;
  return $o->np; });
t(13, function() { try { @tt('x' . $u); } catch (TypeError $e) { } return w(); });
t(14, function() { try { $x = @tt($u . 'z'); } catch (TypeError $e) { } $y = $u2; return k(); });
t(15, function() { $r = @tt(1.5); return [$r, $u, k()]; });
t(16, function() { try { @thrower($u, 1.5); } catch (Error $e) { } return tt(2.5); });
t(17, function() { $x = @$u; $y = @$a['k']; return tt(1.5) . k(); });
t(18, function() { try { @tt(new stdClass); } catch (TypeError $e) { } return $u . k(); });
t(19, function() { try { $q = @(w() . tt('zz')); } catch (TypeError $e) { } return w(); });
t(20, function() { try { try { @tt($u); } finally { $z = $u3; } } catch (TypeError $e) { } return k(); });
L::$mode = 'echo'; set_error_handler('h');
t(21, function() { $o = new stdClass; try { @tn(null, 1.5, $o->np); } catch (TypeError $e) { } return k(); });
t(22, function() { $o = new stdClass; try { @tt($u); } catch (TypeError $e) { }
  $a = 1;
  $b = 2;
  return $o->np; });
t(23, function() { try { @tt('x' . $u); } catch (TypeError $e) { } return w(); });
t(24, function() { try { $x = @tt($u . 'z'); } catch (TypeError $e) { } $y = $u2; return k(); });
t(25, function() { $r = @tt(1.5); return [$r, $u, k()]; });
t(26, function() { try { @thrower($u, 1.5); } catch (Error $e) { } return tt(2.5); });
t(27, function() { $x = @$u; $y = @$a['k']; return tt(1.5) . k(); });
t(28, function() { try { @tt(new stdClass); } catch (TypeError $e) { } return $u . k(); });
t(29, function() { try { $q = @(w() . tt('zz')); } catch (TypeError $e) { } return w(); });
t(30, function() { try { try { @tt($u); } finally { $z = $u3; } } catch (TypeError $e) { } return k(); });
L::$mode = 'false'; set_error_handler('h');
t(31, function() { $o = new stdClass; try { @tn(null, 1.5, $o->np); } catch (TypeError $e) { } return k(); });
t(32, function() { $o = new stdClass; try { @tt($u); } catch (TypeError $e) { }
  $a = 1;
  $b = 2;
  return $o->np; });
t(33, function() { try { @tt('x' . $u); } catch (TypeError $e) { } return w(); });
t(34, function() { try { $x = @tt($u . 'z'); } catch (TypeError $e) { } $y = $u2; return k(); });
t(35, function() { $r = @tt(1.5); return [$r, $u, k()]; });
t(36, function() { try { @thrower($u, 1.5); } catch (Error $e) { } return tt(2.5); });
t(37, function() { $x = @$u; $y = @$a['k']; return tt(1.5) . k(); });
t(38, function() { try { @tt(new stdClass); } catch (TypeError $e) { } return $u . k(); });
t(39, function() { try { $q = @(w() . tt('zz')); } catch (TypeError $e) { } return w(); });
t(40, function() { try { try { @tt($u); } finally { $z = $u3; } } catch (TypeError $e) { } return k(); });
L::$mode = 'throw'; set_error_handler('h');
t(41, function() { $o = new stdClass; try { @tn(null, 1.5, $o->np); } catch (TypeError $e) { } return k(); });
t(42, function() { $o = new stdClass; try { @tt($u); } catch (TypeError $e) { }
  $a = 1;
  $b = 2;
  return $o->np; });
t(43, function() { try { @tt('x' . $u); } catch (TypeError $e) { } return w(); });
t(44, function() { try { $x = @tt($u . 'z'); } catch (TypeError $e) { } $y = $u2; return k(); });
t(45, function() { $r = @tt(1.5); return [$r, $u, k()]; });
t(46, function() { try { @thrower($u, 1.5); } catch (Error $e) { } return tt(2.5); });
t(47, function() { $x = @$u; $y = @$a['k']; return tt(1.5) . k(); });
t(48, function() { try { @tt(new stdClass); } catch (TypeError $e) { } return $u . k(); });
t(49, function() { try { $q = @(w() . tt('zz')); } catch (TypeError $e) { } return w(); });
t(50, function() { try { try { @tt($u); } finally { $z = $u3; } } catch (TypeError $e) { } return k(); });
