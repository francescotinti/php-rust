<?php
class C { function m() {} } $o = new C; unset($o->m());
echo "Done\n";
