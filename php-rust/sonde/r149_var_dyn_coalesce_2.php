<?php
$k = "nope"; echo $$k->p ?? "d", "\n"; $o = new stdClass; $o->p = 3; $k = "o"; echo $$k->p ?? "d", $$k->q ?? "e", "\n";
