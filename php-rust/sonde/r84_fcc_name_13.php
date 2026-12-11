<?php
namespace A\B; function g() { return 1; } $c = g(...); echo $c(), (\A\B\g(...))(), (namespace\g(...))(); try { $x = \A\nog(...); } catch (\Error $e) { echo $e->getMessage(); }
