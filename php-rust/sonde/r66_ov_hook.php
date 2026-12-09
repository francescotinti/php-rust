<?php
class P { public $p { get => 1; } } class C extends P { public $p { #[\Override] get => 2; } } echo "hook ok\n";
