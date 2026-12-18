<?php
#[\Deprecated(TEST)] const TEST = "from itself"; echo TEST, "\n"; #[\Deprecated] const T2 = "a"; #[\Deprecated(T2)] const T3 = "b"; echo T3, "\n"; echo TEST, "\n";
