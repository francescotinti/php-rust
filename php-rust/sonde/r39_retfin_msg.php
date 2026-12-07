<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', substr($e->getMessage(), 0, 60), ' @', $e->getLine(), "\n"; } }

function w() { return "5 apples" + 1; }
function un() { $a = []; return $a['nokey']; }
function k() { try { $z = 1; } catch (Exception $e) { return 'KC'; } return 'k'; }
class D { public $n; function __construct($n = 'd') { $this->n = $n; } function __destruct() { echo "[dtor {$this->n} in]"; try { $a = 1; } catch (Throwable $e) { echo '[d-caught]'; } echo "[dtor out]"; } }
class D2 { function __destruct() { try { echo "[d2]"; } finally { echo "[d2f]"; } } }
class C { public $v = 0; function __construct() { try { $this->v = 'c'; echo '[ctor]'; } finally { } } function __destruct() { echo '[C dtor]'; } }
function g() { try { echo '[g start]'; $x = yield 1; echo "[g got $x]"; yield 2; } catch (Throwable $e) { echo '[g caught]'; yield 'GC'; } finally { echo '[g fin]'; } }
function rec($n) { try { if ($n > 0) { return $u . rec($n - 1); } return 'r'; } catch (ErrorException $e) { return "RC$n"; } }
function rec2($n) { if ($n == 0) { return k(); } $x = w(); return rec2($n - 1) . $n; }
function deep() { $x = w(); return mid(); } function mid() { return k() . 'm'; }
function tw() { try { $x = w(); return 'tw'; } catch (ErrorException $e) { return 'TWC'; } }
function tf() { try { $x = w(); } finally { echo '[tf fin]'; } return 'tf'; }
function tn() { try { return k() . $u; } catch (ErrorException $e) { return 'TNC'; } }
function ti() { try { $x = un(); try { $y = w(); } catch (ErrorException $e) { return 'inner'; } } catch (ErrorException $e) { return 'outer'; } return 'ti'; }
function tc() { try { throw new Exception('x'); } catch (Exception $e) { $x = w(); return k(); } }
function tfin() { try { return 'a'; } finally { $x = w(); $y = k(); } }
function sta() { static $s = null; $s ??= k(); return $s; }
set_error_handler(function($n,$s,$f,$l){ echo "[", substr($s,0,22), "]"; return true; });

function r1() { try { $x = w(); return 5; } catch (ErrorException $e) { return 'caught'; } }
function r2() { try { $x = w(); return 5; } finally { echo '[fin]'; } }
function r3() { try { $x = w(); return 5; } finally { try { $y = 1; } catch (ErrorException $e) { return 'c2'; } } }
function r4() { try { $x = w(); return 5; } finally { try { $y = un(); } catch (ErrorException $e) { return 'c2'; } } }
function r5() { try { $x = w(); return 5; } finally { $z = k(); } }
function r6() { try { $x = w(); return 5; } finally { foreach ([1] as $i) { try { $y = 1; } finally { } } } }
function r7() { foreach ([1, 2] as $i) { try { $x = w(); continue; } finally { try { $y = 1; } catch (ErrorException $e) { return 'c2'; } } } return 'end'; }
function r8() { try { try { $x = w(); return 5; } finally { try { $y = 1; } finally { } } } catch (ErrorException $e) { return 'outer'; } }
function r9() { try { $x = w(); throw new LogicException('L'); } catch (LogicException $e) { return 'LE'; } finally { try { $y = 1; } catch (ErrorException $e) { return 'c2'; } } }
function r10() { try { $x = w(); return 5; } finally { try { $y = 1; } catch (ErrorException $e) { echo '[swallowed]'; } } }
t(1, fn() => r1()); t(2, fn() => r2()); t(3, fn() => r3()); t(4, fn() => r4()); t(5, fn() => r5()); t(6, fn() => r6()); t(7, fn() => r7()); t(8, fn() => r8()); t(9, fn() => r9()); t(10, fn() => r10());
