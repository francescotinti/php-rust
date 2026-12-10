<?php
class C { function m() {} } $o = new C; $x = &$o->m(); echo "ok";
echo "Done\n";
