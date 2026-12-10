<?php
$o = new stdClass; $o->a = new stdClass; $o->a->b["c"] = 1; $o?->a; isset($o?->a->b); echo $o?->a?->b["c"];
echo "Done\n";
