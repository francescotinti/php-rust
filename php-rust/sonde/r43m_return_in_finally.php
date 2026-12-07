<?php
function a() { $o='';
  try { try { throw new LogicException('x'); } finally { $o.='F'; foreach ([1,2,3] as $v) { $o.='('; if ($v == 2) return $o.'R'; $o.=')'; } } } finally { $o.='G'; }
  return $o.'end'; }
function b() { $o='';
  try { try { throw new LogicException('x'); } finally { $o.='F'; return $o.'R'; } } finally { $o.='G'; }
  return $o.'end'; }
function c() { $o='';
  try { throw new LogicException('x'); } finally { $o.='F'; foreach ([1,2,3] as $v) { return $o.'R'; } }
  return $o.'end'; }
function d() { $o='';
  try { try { try { throw new LogicException('x'); } finally { $o.='F'; } } finally { $o.='G'; return $o.'R'; } } finally { $o.='H'; }
  return $o.'end'; }
function e() { $o='';
  try { try { return $o.'R1'; } finally { $o.='F'; throw new LogicException('x'); } } catch (LogicException $e) { $o.='C'; } finally { $o.='G'; }
  return $o.'end'; }
function f() { $o='';
  try { try { throw new LogicException('x'); } finally { $o.='F'; try { return $o.'R'; } finally { $o.='I'; } } } finally { $o.='G'; }
  return $o.'end'; }
foreach (['a','b','c','d','e','f'] as $f) { echo "#$f "; try { echo $f(); } catch (Throwable $e) { echo get_class($e); } echo "\n"; }
