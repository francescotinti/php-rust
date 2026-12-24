<?php
trait T { const A=1; } try { echo T::A; } catch (Error $e) { echo $e->getMessage(),"\n"; } $t="T"; try { echo $t::A; } catch (Error $e) { echo $e->getMessage(),"\n"; } $n="A"; try { echo T::{$n}; } catch (Error $e) { echo $e->getMessage(),"\n"; } class U { use T; } var_dump(U::A);
