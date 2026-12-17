<?php
if (true) { class C1 { function m(int $a = null) {} } } function later() { class C2 { function m(int $a = null) {} private function __get($n) {} } } later(); echo "ok\n";
