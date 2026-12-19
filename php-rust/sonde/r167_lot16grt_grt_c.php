<?php
function g(){ yield 1; throw new Exception("x"); } $g = g(); try { foreach ($g as $v); } catch (Exception $e) { echo "caught\n"; } function o($g){ yield 0; yield from $g; } try { foreach (o($g) as $v) { echo $v, "\n"; } } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }
