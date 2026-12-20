<?php
echo "before\n"; interface I{function m(int $a);} class Q implements I{function m(string $a){}} echo "ok";
