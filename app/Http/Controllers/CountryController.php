<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCountryRequest;
use App\Http\Requests\UpdateCountryRequest;
use App\Models\Country;
use PHPUnit\Framework\Constraint\Count;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $country = Country::find(1);
        // $country = $country->user()->get();
        // $posts = $country->posts;
        // return $posts;

        // $collection = collect([1, 2, 3, 4, 5, 6]);
        // $result = $collection->filter(function ($item) {
        //     return $item > 2;
        // });
        // return $result;

        // $countries = Country::all();
        // $result = $countries->filter(function ($country) {
        //     return $country->status == 'unactive';
        // });
        // return $result;

        // $countries = Country::all();
        // $result = $countries->map(function ($country) {
        //     return strtolower($country->name);
        // });
        // return $result;

        // $countries = Country::all()->pluck('name');
        // return $countries;

        // $countries = Country::all();
        // $hasCountries = $countries->pluck('name')->contains('Thai');
        // return $hasCountries ? 'Yes' : 'No';

        $result = Country::where('status', 'active')->get()->last();
        return $result;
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
    public function store(StoreCountryRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Country $country)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Country $country)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCountryRequest $request, Country $country)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Country $country)
    {
        //
    }
}
