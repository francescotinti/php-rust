<?php
function f($a,$b=2){unset($a);throw new LogicException('x');}
f(1);
