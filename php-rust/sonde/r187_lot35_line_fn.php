<?php
function t() { echo (new Exception)->getTraceAsString(), "\n"; }
t
(
  1,
  2
);
echo implode(
  ",",
  [__LINE__]
), "\n";
function g() { return debug_backtrace()[0]["line"]; }
echo g(

), "|", g(
  g(
  ),
  3
), "\n";
