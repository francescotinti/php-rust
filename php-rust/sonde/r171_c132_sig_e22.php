<?php
trait T{abstract private function m(self $x): self;} class C{use T; private function m(int $x): int{return 1;}}
