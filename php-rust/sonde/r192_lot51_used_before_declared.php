<?php
interface I {} try { echo C::K, "\n"; } catch (Error $e) { echo $e->getMessage(), "\n"; } class C implements I { const K = 5; } echo C::K, "\n";
