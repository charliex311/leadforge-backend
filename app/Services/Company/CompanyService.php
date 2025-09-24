<?php
namespace App\Services\Company;

use App\Repositories\Address\AddressRepository;
use App\Repositories\Company\CompanyRepository;
use App\Services\AiAssistant\AiAssistantService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CompanyService
{
    protected $companyRepository;

    public function __construct()
    {
        $this->companyRepository = new CompanyRepository();
    }

    public function getAllCompanies()
    {
        return $this->companyRepository->getAll();
    }

    public function getCompanyById($id)
    {
        return $this->companyRepository->findById($id);
    }

    public function getCompanyByUuid($uuid)
    {
        return $this->companyRepository->findByUuid($uuid);
    }

    public function createCompany(array $data)
    {
        return $this->companyRepository->create($data);
    }

    public function updateCompany(string $id, array $data)
    {
        return $this->companyRepository->update($id, $data);
    }

    public function deleteCompany($id)
    {
        return $this->companyRepository->delete($id);
    }

    function createCompanyAndAddress(array $data) {
        //Create the company here
        return DB::transaction(function() use ($data){
            $company = $this->companyRepository->create($data);

            //Create the address here
            if ($company && $company instanceof Model) {
                $addressData = $data['address'] ?? [];

                (new AddressRepository)->createAndAttach($company, $addressData);
            }

            //Initializee the AI assistant for the company
            (new AiAssistantService)->initializeAssistantForCompany($company);

            return $company;
        });
    }

    function updateCompanyAndAddress(string $id, array $data) {
        $company = $this->companyRepository->update($id, $data);

        if ($company && $company instanceof Model) {
            $addressData = $data['address'] ?? [];

            (new AddressRepository)->updateOrCreateAndAttach($company, $addressData);
        }

        return $company;
    }
}
