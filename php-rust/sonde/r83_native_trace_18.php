<?php
function g() { yield 1; echo (new Exception)->getTraceAsString(), "\n"; yield 2; } foreach (g() as $v) {} $g = g(); $g->current(); $g->next(); iterator_to_array(g());
