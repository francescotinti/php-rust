<?php
function t(){ $f = Closure::fromCallable("compact"); $a=1; try { return $f("a"); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
