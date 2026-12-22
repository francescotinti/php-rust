<?php
function g(): mixed { yield 1; } foreach (g() as $v) var_dump($v); var_dump(g()->getReturn ?? 0);
