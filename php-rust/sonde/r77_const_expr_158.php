<?php
const G1 = 1, G2 = G1 + 1, G3 = [G1, G2], G4 = new ArrayObject([1]), G5 = strtoupper(...), G6 = static function () { return G2; }, G7 = (object) ["a" => G1], G8 = G3[1], G9 = G4 ?? 1; echo G2, count(G4), (G5)("a"), (G6)(), G7->a, G8;
echo "Done\n";
