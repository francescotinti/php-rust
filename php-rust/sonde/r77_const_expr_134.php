<?php
enum E: int { case A = 1 + 1; case B = self::A->value + 5; const X = new stdClass; }
echo "Done\n";
