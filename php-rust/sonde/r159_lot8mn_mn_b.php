<?php
echo "pre\n"; class C { static function __callStatic($n, $a) { echo "c\n"; } } C::{1.0}();
