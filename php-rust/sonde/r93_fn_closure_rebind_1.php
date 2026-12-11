<?php
class U {} $c = Closure::fromCallable("strtoupper"); echo json_encode(@$c->call(new U, "a")), json_encode(@$c->bindTo(new U) === null);
