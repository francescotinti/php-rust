<?php
class Bar {} $b = new Bar; var_dump($b == 1.5, $b > 1.0, $b == "1", $b == [1], $b === "x"); var_dump((int)$b, intval($b), (float)$b);
