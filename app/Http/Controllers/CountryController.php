<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Country;
use PHPUnit\Framework\Constraint\Count;
use Yajra\DataTables\Facades\DataTables;

class CountryController extends Controller
{
    public function index()
    {
        return view('index');
    } // End Method

    public function storeCountry(Request $request)
    {
        //validate the form
        $request->validate([
            'country_name' => 'required|unique:countries,country_name',
            'capital_city' => 'required'
        ], [
            'country_name.required' => 'Country name field is required.',
            'country_name.unique' => 'Country name is already exists.',
            'capital_city.required' => 'Capital city field is required.'
        ]);

        //Store new country details
        $country = new Country();
        $country->country_name = $request->country_name;
        $country->capital_city = $request->capital_city;
        $save = $country->save();

        if ($save) {
            return response()->json(['status' => 1, 'message' => 'New country has been successfully added!']);
        } else {
            return response()->json(['status' => 0, 'message' => 'Something went wrong.']);
        }
    } // End Method

    public function getCountries(Request $request)
    {
        if ($request->ajax()) {
            $data = Country::select(['id', 'country_name', 'capital_city'])
                ->orderBy('country_name', 'asc');
            return DataTables::of($data)
                ->addColumn('actions', function ($row) {
                    return '<div class="btn-group">
                    <button class="btn btn-sm btn-primary" data-id="' . $row['id'] . '" id="editCountryBtn">Update</button>
                    <button class="btn btn-sm btn-danger" data-id="' . $row['id'] . '" id="deleteCountryBtn">Delete</button>
                    </div>';
                })
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" name="country_checkbox" data-id="' . $row['id'] . '">';
                })
                ->rawColumns(['actions', 'checkbox'])
                ->make(true);
        }
    } // End Method

    public function getCountry(Request $request)
    {
        $country_id = $request->id;
        $country = Country::findOrFail($country_id);
        return response()->json(['data' => $country]);
    } // End Method

    public function updateCountry(Request $request)
    {
        // dd($request->all());
        $country_id = $request->country_id;
        $country = Country::findOrFail($country_id);

        // Validate the form
        $request->validate([
            'country_name' => 'required|unique:countries,country_name,' . $country_id,
            'capital_city' => 'required'
        ], [
            'country_name.required' => 'Country name field is required',
            'country_name.unique' => 'Country name is already exists.',
            'capital_city.required' => 'Capital city field is required.'
        ]);

        //UPDATE COUNTRY INFO
        $country->country_name = $request->country_name;
        $country->capital_city = $request->capital_city;
        $save = $country->save();

        if ($save) {
            return response()->json(['status' => 1, 'message' => 'Country info have been updated successfully!']);
        } else {
            return response()->json(['status' => 0, 'message' => 'Something went wrong.']);
        }
    } // End Method

    public function deleteCountry(Request $request)
    {
        $country = Country::findOrFail($request->id);
        $del = $country->delete();

        if ($del) {
            return response()->json(['status' => 1, 'message' => 'Country has been deleted successfully from list!']);
        } else {
            return response()->json(['status' => 0, 'message' => 'Something went wrong.']);
        }
    }

    public function deleteMultiple(Request $request)
    {
        $ids = $request->countries_ids;
        $del = Country::whereIn('id', $ids)->delete();

        if ($del) {
            return response()->json(['status' => 1, 'message' => 'Some countries has been deleted successfully from list.']);
        } else {
            return response()->json(['status' => 0, 'message' => 'Something went wrong.']);
        }
    }
}
