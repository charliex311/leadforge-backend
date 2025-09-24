<?php
namespace App\Services\Country;

use App\Repositories\Country\CountryRepository;

class CountryService{
    protected $countryRepository;

    public function __construct()
    {
        $this->countryRepository = new CountryRepository;
    }

    public function getAllCountries()
    {
        return $this->countryRepository->getAll();
    }
}
