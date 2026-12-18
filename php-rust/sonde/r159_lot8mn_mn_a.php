<?php
echo "pre\n"; class C { function __call($n, $a) { echo "c\n"; } } $c = new C; $c->{0}();
