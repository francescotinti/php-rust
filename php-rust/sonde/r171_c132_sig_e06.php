<?php
echo "before\n"; interface I{function m(int $a);} enum E implements I{case X; function m(string $a){}} echo "ok";
