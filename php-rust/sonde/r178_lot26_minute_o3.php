<?php
interface I { public $prop { get; } }
class B implements I { public $prop {
 #[Override]
 get => 2;
 #[Override]
 set => 3; } }
echo "ok";
