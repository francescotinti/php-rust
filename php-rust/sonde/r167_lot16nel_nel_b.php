<?php
try { $d[]->foo = 1; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump($d); try { $z[]->a[] = 1; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump($z); $ok = [new stdClass]; $ok[0]->a = 1; $ok[1][2] = 3; var_dump($ok);
