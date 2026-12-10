<?php
class V7 { function __construct(public readonly array $a = [], protected ?Closure $c = null, private $d = new ArrayObject(), public $e = V7::class) {} } echo count((new V7)->a);
echo "Done\n";
