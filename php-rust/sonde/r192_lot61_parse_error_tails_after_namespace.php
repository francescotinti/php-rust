<?php
foreach (['var_dump(new namespace::$foo);', '$x = new namespace;', '$x = new namespace();', 'namespace::f();', '$x = namespace::$foo;', 'echo namespace;', 'f(1, new namespace);'] as $c) { try { eval($c); echo "ok\n"; } catch (ParseError $e) { echo $e->getMessage(), "\n"; } }
