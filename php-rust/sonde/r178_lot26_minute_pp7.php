<?php
class Foo {}
class Bar extends Foo { function m() { return function(): parent|parent {}; } }
echo "ok";
