<?php

namespace DvK\Laravel\Vat;

/**
 * ibericode/vat 1.x country list plus Curaçao (CW), which it lacks.
 */
class Countries extends \DvK\Vat\Countries
{
    public function all() : array
    {
        $all = parent::all();
        $at = array_search('CY', array_keys($all), true);

        return array_slice($all, 0, (int) $at, true) + ['CW' => 'Curaçao'] + array_slice($all, (int) $at, null, true);
    }

    public function name(string $code) : string
    {
        return $this->all()[strtoupper($code)];
    }

    public function validateCountryCode(string $countryCode) : bool
    {
        return isset($this->all()[$countryCode]);
    }
}
