<?php
class A { const B = 1; } enum E { case X; } foreach (["A::B1", "NOPE", "ns\\NOPE", "Nope::X", "E::Y", "A::", "::B", "A::B", "E::X", "\\A::B", "\\A::Z", "a::Q"] as $n) { try { var_dump(constant($n)); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
