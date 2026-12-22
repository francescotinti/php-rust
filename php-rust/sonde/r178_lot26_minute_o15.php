<?php
class DemoClass {
 public string $hooked {
  #[DelayedTargetValidation]
  #[Override] // x
  get => $this->hooked;
  set => $value;
 }
}
