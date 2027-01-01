<?php
$o = new stdClass; $o->a = 1; next($o); $o->b = 2; var_dump(current($o), key($o)); var_dump(next($o));
