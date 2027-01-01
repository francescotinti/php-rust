<?php
class H extends SplHeap {
    protected function compare(mixed $a, mixed $b): int { return $a <=> $b; }
}
$h = new H; $h->insert(1); echo $h->top(), "\n";
