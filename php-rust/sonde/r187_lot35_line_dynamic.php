<?php
function t() { echo (new Exception)->getTraceAsString(), "\n"; }
class A { function m() { t(); } function __invoke() { t(); } }
$a = new A;
$f = "t";
$f
(
  1
);
"t"
(
  2
);
$a
(
  1
);
[$a, "m"]
(
  5
);
$c = t
  (
    ...
  );
$c
(
);
