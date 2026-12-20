<?php
class A{function m(): static{return $this;}} class B extends A{function m(): self{return $this;}}
