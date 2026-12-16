<?php

namespace DvK\Tests\LaravelVat;

use DvK\Laravel\Vat\Facades\Countries as CountriesFacade; 
use DvK\Laravel\Vat\Facades\Rates as RatesFacade; 
use DvK\Laravel\Vat\Facades\Validator as ValidatorFacade; 

use DvK\Vat\Countries;
use DvK\Vat\Rates\Rates;
use DvK\Vat\Validator;

use Orchestra\Testbench\TestCase;

class FacadesTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [\DvK\Laravel\Vat\VatServiceProvider::class];
    }

    public function testCountries() 
    {
        self::assertEquals((new \DvK\Laravel\Vat\Countries())->all(), CountriesFacade::all());
    }

    public function testRates() 
    {
        self::assertEquals((new Rates())->all(), RatesFacade::all());
    }

    public function testValidator() 
    {
        self::assertEquals((new Validator())->validateFormat('foobar'), ValidatorFacade::validateFormat('foobar'));
    }
}