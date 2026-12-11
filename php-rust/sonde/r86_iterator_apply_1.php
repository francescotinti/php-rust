<?php
function g() { yield 1; yield 2; } var_dump(iterator_apply(g(), fn() => true)); try { iterator_apply(new ArrayIterator([1]), fn() => true, [1], 2); } catch (Error $e) { echo get_class($e), $e->getMessage(); } try { iterator_apply([1], fn() => true); } catch (Error $e) { echo get_class($e), $e->getMessage(); }
