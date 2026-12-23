<?php
function t($c){ try { $c(); } catch (Throwable $e) { echo get_class($e), ":", $e->getLine(), "|", $e->getMessage(), "|", explode("\n", $e->getTraceAsString())[0], "\n"; } }
function g($a){}
t(function(){ g(
); });
t(function(){ strrev(
  []
); });
t(function(){ array_map(
  "nope",
  []
); });
t(function(){ intdiv(
  1,
  0
); });
t(function(){ nofn
(
  1
); });
t(function(){ $o = null; $o
  ->
  m
  (
    1
  ); });
t(function(){ new
  Nope
  (
    1
  ); });
trigger_error
(
  "w1"
);
