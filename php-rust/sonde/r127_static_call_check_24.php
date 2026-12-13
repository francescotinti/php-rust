<?php
class A { function m() { return 1; } } $o = new A; var_dump($o::m ?? null);
