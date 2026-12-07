<?php
// goto out of a foreach, then a caught exception in a later foreach of the same function
function thr() { throw new LogicException('y'); }
function f() { $o = '';
  foreach ([1, 2] as $a) { goto out; }
  out:
  foreach ([7, 8, 9] as $v) { try { if ($v == 8) thr(); $o .= $v; } catch (LogicException $e) { $o .= 'C'; } }
  return $o; }
echo "#1 ", f(), "\n";
// top level too
echo "#2 "; $o = ''; foreach (['a', 'b'] as $k => $a) { foreach ([3, 4] as $b) { goto done; } } done: foreach ([7, 8, 9] as $v) { try { if ($v == 8) thr(); $o .= $v; } catch (LogicException $e) { $o .= 'C'; } } echo $o, "\n";
