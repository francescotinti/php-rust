<?php
class P { const OK = P::V + 1; const V = 2; private const H = 5; const I = P::H; const ARR = [P::V => P::OK]; } class Q extends P { const C = self::OK; const D = Q::C . "x"; } var_dump(P::OK, P::I, P::ARR, Q::C, Q::D);
