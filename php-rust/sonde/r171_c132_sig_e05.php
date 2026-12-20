<?php
echo "before\n"; interface I{function m(int $a);} interface J extends I{function m(string $a);} echo "ok";
