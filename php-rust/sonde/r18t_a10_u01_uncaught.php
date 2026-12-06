<?php
function f(int $a,$b,...$r){throw new LogicException('x');}
function g(){f(1,2,k:3);}
g();
