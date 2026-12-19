<?php
function g(){ yield 1; } $g = g(); try { $g->foo = 1; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } try { $g->foo[] = 1; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }
