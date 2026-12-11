<?php
function f() { array_map(function ($x) { return 1 % 0; }, [1]); } try { f(); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; }
