<?php
class Vk { const A = 1 ? 2 : 3; const B = 0 ?: 4; const C = null ?? 5; const D = (1) + (2); const E = ((1 + 2)) * 3; const F = 1 ? Vk::A : $nope; const G = 0 && $nope; const H = 1 || nope(); const I = "x" ?? nope(); const J = false ? nope() : 6; const K = true ?: $nope; } var_dump(Vk::F, Vk::G, Vk::H, Vk::I, Vk::J, Vk::K);
echo "Done\n";
