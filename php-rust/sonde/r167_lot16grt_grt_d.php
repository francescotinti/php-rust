<?php
$g = (function(){ yield 1; return $zz; })(); $g->current(); set_error_handler(function($n,$s){ throw new ErrorException($s); }); try { $g->next(); } catch (ErrorException $e) { echo "caught:", $e->getMessage(), "\n"; } restore_error_handler(); var_dump($g->valid(), $g->getReturn());
