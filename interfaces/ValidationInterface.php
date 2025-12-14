<?php

interface ValidationInterface {
    public function validate(array $data): bool;
    public function getErrors(): array;
}
