<?php
class Foo {}
class Bar extends Foo { function m(): parent|int { return 1; } public ?parent $p; }
echo "ok";
