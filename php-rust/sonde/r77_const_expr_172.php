<?php
class Vp { const A = ["a" => ["b" => ["c" => 1]]]["a"]["b"]["c"]; const B = [1, 2, 3][2]; const C = "str"[0] . "ing"[-1]; const D = [...self::E, ...[3]]; const E = [1, 2]; const F = ["x" => 1, ...["y" => 2]]; } var_dump(Vp::A, Vp::B, Vp::C, Vp::D, Vp::F);
echo "Done\n";
