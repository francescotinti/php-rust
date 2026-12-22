<?php
enum E: int { const int C = 1; case X = 1; }
interface I { const int|string D = 1; }
enum F implements I { const array D = []; }
