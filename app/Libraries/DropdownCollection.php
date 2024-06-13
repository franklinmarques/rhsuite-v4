<?php

namespace App\Libraries;

use ArrayObject;

class DropdownCollection extends ArrayObject
{
    public const DEFAULT_KEY = '';
    public const DEFAULT_LABEL = '';

    public function hasKey(string|int $key): bool
    {
        return $key && $this->offsetExists($key);
    }

    public function getForm($value = ''): string
    {
        return form_dropdown('', $this->getArrayCopy(), $value);
    }

    public function setDefaultOption(string $label, string|int $key = ''): static
    {
        $this->DEFAULT_KEY = $key;
        $this->DEFAULT_LABEL = $label;
        $this->append([$key => $label]);
        $this->asort();
        return $this;
    }
}