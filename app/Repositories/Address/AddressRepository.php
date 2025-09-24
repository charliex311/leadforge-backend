<?php
namespace App\Repositories\Address;

use App\Models\Address;
use App\Traits\HasAddress;
use App\Traits\HasAddresses;
use Illuminate\Database\Eloquent\Model;


class AddressRepository{

    public function create(array $data)
    {
        return Address::create($data);
    }

    public function findById($id)
    {
        return Address::find($id);
    }

    public function update($id, array $data)
    {
        $address = Address::find($id);
        if ($address) {
            $address->update($data);
            return $address;
        }
        return null;
    }

    public function delete($id)
    {
        $address = Address::find($id);
        if ($address) {
            $address->delete();
            return true;
        }
        return false;
    }

    function createAndAttach(Model $model, array $address) {
        //Check if the provided model has the trait or not.

        if(in_array(HasAddress::class, class_uses($model))){
            //Create and attach the address here
            $model->address()->create($address);

            //Return the core model here
            return $model;
        }
    }

    function updateOrCreateAndAttach(Model $model, array $address) {
        //Check if the provided model has the trait or not.

        if(in_array(HasAddress::class, class_uses($model))){
            //Create and attach the address here
            if($model->address){
                $model->address->update($address);
            } else {
                $model->address()->create($address);
            }

            //Return the core model here
            return $model;
        }
    }
}
