<?php
class Foo {}
$o = new class extends Foo { function m(): parent|Foo {} };
echo "ok";
