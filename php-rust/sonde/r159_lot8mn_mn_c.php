<?php
echo "pre\n"; class C { function __call($n, $a) { echo "c $n\n"; } } $c = new C; $c->{"0"}(); $c->{"a"."b"}(); $c?->{null}();
