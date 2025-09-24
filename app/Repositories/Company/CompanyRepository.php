<?php
namespace App\Repositories\Company;

use App\Models\Company;

class CompanyRepository
{
    // Assume this class has methods

    public function getAll()
    {
        //Return the companies of the logged in user
    }

    public function findById($id)
    {
        // Logic to find a company by ID
    }

    public function create(array $data)
    {
        //Create the company here
        $company = new Company;
        $company->name = $data['name'];
        $company->email = $data['email'];
        $company->phone = $data['phone'];
        $company->website = $data['website'];

        if($company->save()){
            return $company;
        }

    }

    public function update($id, array $data)
    {
        $company = $this->findByUuid($id);

        if($company){
            $company->name = $data['name'] ?? $company->name;
            $company->email = $data['email'] ?? $company->email;
            $company->phone = $data['phone'] ?? $company->phone;
            $company->website = $data['website'] ?? $company->website;

            if($company->save()){
                return $company;
            }
        }

        return null;
    }

    public function delete($id)
    {
        // Logic to delete a company
    }

    public function findByUuid($uuid){
        return Company::with(['address', 'address.country'])->where('uuid', $uuid)->firstOrFail();
    }

    public static function getMiddlewareThread(Company $company) {
        return $company->aiAssistant?->threads()->where('thread_type', 'middleware')->first();

    }
}
