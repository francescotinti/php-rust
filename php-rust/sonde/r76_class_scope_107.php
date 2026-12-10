<?php
$o = new class extends ArrayObject { function f() { return parent::count(); } }; echo $o->f();
echo "Done\n";
