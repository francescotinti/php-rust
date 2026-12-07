<?php
// break/continue routed through a finally whose body loops over a try/finally, then a caught exception in a later foreach
function thr() { throw new LogicException('y'); }
function f() { $o = '';
  foreach ([1, 2] as $j) { try { break; } finally { foreach (['x'] as $r) { try { $o .= 'f'; } finally { $o .= 'g'; } } } }
  foreach ([7, 8, 9] as $v) { try { if ($v == 8) thr(); $o .= $v; } catch (LogicException $e) { $o .= 'C'; } }
  return $o; }
echo "#1 ", f(), "\n";
function g() { $o = '';
  for ($i = 0; $i < 2; $i++) { try { continue; } finally { foreach (['q'] as $r) { try { $o .= 'x'; } finally { $o .= 'y'; } } } }
  foreach ([7, 8, 9] as $v) { try { if ($v == 8) thr(); $o .= $v; } catch (LogicException $e) { $o .= 'C'; } }
  return $o; }
echo "#2 ", g(), "\n";
function h() { $o = '';
  switch (1) { case 1: try { break; } finally { foreach (['q'] as $r) { try { $o .= 'x'; } finally { $o .= 'y'; } } } }
  foreach ([7, 8, 9] as $v) { try { if ($v == 8) thr(); $o .= $v; } catch (LogicException $e) { $o .= 'C'; } }
  return $o; }
echo "#3 ", h(), "\n";
