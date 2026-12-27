<?php
foreach (['$x = "{$a b}";', '$x = "{$a[0] b}";', '$$ = 1;', 'use function A\{function b};', 'use const A\{const b, c};', 'use A\{function b, const c};', '$x = "{$a->b c}";'] as $c) { try { eval($c); echo "ok\n"; } catch (ParseError $e) { echo $e->getMessage(), "\n"; } }
