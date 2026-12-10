<?php
class Ra { const C = 1 ?: 2; const D = 1 ?? 2; const E = [1][0]; const F = "a" . 1; const G = !1; const H = (int) "5"; } echo Ra::H;
echo "Done\n";
