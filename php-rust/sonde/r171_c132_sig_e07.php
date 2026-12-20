<?php
echo "before\n"; trait T{abstract function m(int $a);} class Q{use T; function m(string $a){}} echo "ok";
