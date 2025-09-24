<?php

namespace App\Http\Controllers;

use App\Http\ApiResponseBuilder;
use App\Http\Requests\CompanyRequest;
use App\Services\Company\CompanyService;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyRequest $request)
    {
        $companyService = new CompanyService;
        $company = $companyService->createCompanyAndAddress($request->validated());


        return $company
            ? ApiResponseBuilder::success($company)
            : ApiResponseBuilder::asError(403)->withMessage("There was a problem while storing the data.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $companyService = new CompanyService;
        $company = $companyService->getCompanyByUuid($id);

        return $company ? ApiResponseBuilder::success($company) : ApiResponseBuilder::asError(403);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CompanyRequest $request, string $id)
    {
        $companyService = new CompanyService;
        $company = $companyService->updateCompanyAndAddress($id, $request->validated());

        return $company
            ? ApiResponseBuilder::success($company)
            : ApiResponseBuilder::asError(403)->withMessage("There was a problem while updating the data.")->build();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
