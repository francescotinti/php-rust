<?php
foreach (["a\nb'c\\d", "x\0y", "0123456789abcdefgh"] as $v) { try { echo match($v) { 9 => 1 }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(),"\n"; } }
