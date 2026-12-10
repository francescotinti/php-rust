<?php
class Vw { const A = 'a' . "b" . <<<X
 c
 X; const B = [self::A => self::A]; const C = self::B[self::A][0]; } var_dump(Vw::C);
echo "Done\n";
