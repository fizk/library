<?php

namespace Library\Filter;

use Laminas\Filter\FilterInterface;

class ToNull implements FilterInterface
{
    public const TYPE_BOOLEAN     = 1;
    public const TYPE_INTEGER     = 2;
    public const TYPE_EMPTY_ARRAY = 4;
    public const TYPE_STRING      = 8;
    public const TYPE_ZERO_STRING = 16;
    public const TYPE_FLOAT       = 32;
    public const TYPE_NULL        = 64;
    public const TYPE_ALL         = 127;

    private int $type;

    public function __construct(?int $types = null)
    {
        $this->type = $types ?? self::TYPE_ALL;
    }

    public function filter(mixed $value): mixed
    {
        // FLOAT (0.0)
        if (($this->type & self::TYPE_FLOAT) !== 0 && $value === 0.0) {
            return null;
        }

        // STRING ZERO ('0')
        if (($this->type & self::TYPE_ZERO_STRING) !== 0 && $value === '0') {
            return null;
        }

        // STRING ('')
        if (($this->type & self::TYPE_STRING) !== 0 && $value === '') {
            return null;
        }

        // EMPTY_ARRAY (array())
        if (($this->type & self::TYPE_EMPTY_ARRAY) !== 0 && $value === []) {
            return null;
        }

        // INTEGER (0)
        if (($this->type & self::TYPE_INTEGER) !== 0 && $value === 0) {
            return null;
        }

        // BOOLEAN (false)
        if (($this->type & self::TYPE_BOOLEAN) !== 0 && $value === false) {
            return null;
        }
        // STRING ('null')
        if (($this->type & self::TYPE_NULL) !== 0 && $value === 'null') {
            return null;
        }

        return $value;
    }

    public function __invoke(mixed $value): mixed
    {
        return $this->filter($value);
    }
}
