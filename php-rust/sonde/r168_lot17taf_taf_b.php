<?php
trait T { private function priv() {} } class Test { use T { priv as final; } } $r = new ReflectionMethod("Test", "priv"); var_dump($r->isFinal(), $r->isPrivate());
