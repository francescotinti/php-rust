<?php
$o = new stdClass; $o->l = [3, 1]; $o->l[] =& $o->l; sort($o->l); echo count($o->l), "\n"; array_push($o->l, 4); echo count($o->l), "\n";
