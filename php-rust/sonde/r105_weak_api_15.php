<?php
$map = new WeakMap; $o = new stdClass; $map[$o] = 1; $c = clone $map; var_dump($c == $map, count($c)); unset($o); var_dump(count($c), count($map));
