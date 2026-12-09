<?php

namespace Library\Filter;

use DateTime;
use DateTimeImmutable;
use Laminas\Filter\FilterInterface;

class ToDate implements FilterInterface
{
    public const FORMAT_DEFAULT = 'Y-m-d';
    /** @var string */
    protected $format = self::FORMAT_DEFAULT;

    public function __construct(?string $format = null)
    {
        $this->format = $format ?? self::FORMAT_DEFAULT;
    }

    public function filter(mixed $value): mixed
    {
        return $this->convertToDateTime($value);
    }

    public function __invoke(mixed $value): mixed
    {
        return $this->filter($value);
    }

    /**
     * Attempts to convert an int, string, or array to a DateTime object
     *
     * @param  string|int|array $param
     * @return null|DateTime
     */
    protected function convertToDateTime($param)
    {
        if ($param instanceof DateTime || $param instanceof DateTimeImmutable) {
            return $param;
        }

        $type = gettype($param);
        if (!in_array($type, ['string', 'integer', 'double', 'array'])) {
            return null;
        }

        $convertMethod = 'convert' . ucfirst($type);
        return $this->{$convertMethod}($param);
    }

    /**
     * Attempts to convert an integer into a DateTime object
     *
     * @param  integer $value
     * @return null|DateTime
     */
    protected function convertInteger($value)
    {
        return date_create("@$value");
    }

    /**
     * Attempts to convert an double into a DateTime object
     *
     * @param  double $value
     * @return null|DateTime
     */
    protected function convertDouble($value)
    {
        return DateTime::createFromFormat('U', $value);
    }

    /**
     * Attempts to convert a string into a DateTime object
     *
     * @param  string $value
     * @return null|DateTime
     */
    protected function convertString($value)
    {
        $date = DateTime::createFromFormat($this->format, $value);

        // Invalid dates can show up as warnings (ie. "2007-02-99")
        // and still return a DateTime object.
        $errors = DateTime::getLastErrors();
        if ($errors && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
            return null;
        }

        return $date;
    }

    /**
     * Implodes the array into a string and proxies to {@link convertString()}.
     *
     * @param  array $value
     * @return null|DateTime
     * @todo   enhance the implosion
     */
    protected function convertArray(array $value)
    {
        return $this->convertString(implode('-', $value));
    }
}
