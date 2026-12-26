<?php
#[A]
#[B]
function f($a) {}
try { f(); } catch (ArgumentCountError $e) { echo $e->getMessage(), "\n"; }
$c = #[A]
  #[B]
  function() { return __FUNCTION__; };
echo $c(), "\n";
#[A]
#[B]
class X {}
echo (new ReflectionClass('X'))->getStartLine(), "\n";
if (true) { class X {} }
