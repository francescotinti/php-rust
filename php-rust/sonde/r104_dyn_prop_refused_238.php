<?php
#[AllowDynamicProperties] class N {} $o = new N; $n = "a"; $o->$n = 1; $o->{"b" . 1} = 2; $s = new stdClass; $s->$n = 1; $s->{"0"} = 2; var_dump($o, $s);
