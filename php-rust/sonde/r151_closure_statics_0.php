<?php
function mk() { return function () { static $n = 0; return ++$n; }; } echo mk()(), mk()(), mk()(), "\n";
