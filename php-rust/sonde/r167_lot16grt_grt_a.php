<?php
function g(){ yield 1; throw new Exception("x"); return 2; } $g = g(); try { foreach ($g as $v); } catch (Exception $e) { echo "caught\n"; } try { var_dump($g->getReturn()); } catch (Exception $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }
