<?php
trait T { const A = 1; } try { echo constant("T::A"); } catch (Error $e) { echo $e->getMessage(); }
