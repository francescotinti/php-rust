<?php
foreach (['const A1 = self::class;', 'const A2 = parent::class;', 'const A3 = [self::class];', 'echo self::class;', 'const A4 = static::class;'] as $c) { try { eval($c); echo "ok\n"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class T { function f() { eval('const FOO = self::class;'); return FOO; } } var_dump((new T)->f());
