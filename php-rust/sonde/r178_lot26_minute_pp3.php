<?php
namespace N; class Foo {}
class Bar extends Foo { function m(): parent|Foo {} }
