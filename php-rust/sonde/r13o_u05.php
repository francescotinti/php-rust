<?php
class K{static function s(string $a,$b,string $c=""){}}
class S{function __toString(){echo "ts\n";return "";}}
K::s(c:new S,a:"");
