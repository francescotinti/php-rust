<?php
$f = "sleep"; var_dump($f(0)); var_dump(array_map("usleep", [1, 2])); var_dump(function_exists("time_nanosleep"), is_callable("sleep")); $r = new ReflectionFunction("sleep"); var_dump($r->isInternal());
