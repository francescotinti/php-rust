<?php
#[Deprecated("gone", since: "2.0")] function f() {} f(); $r = (new ReflectionFunction("f"))->getAttributes()[0]; var_dump($r->getName(), $r->getArguments(), $r->newInstance());
