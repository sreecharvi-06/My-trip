<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Http;

// class CityController extends Controller
// {
//     public function loadCityData()
//     {
//         // Fetch data from the API endpoint
//         $response = Http::get('https://cdnayak2000-qtrip.onrender.com/cities');

//         // Check if the request was successful
        // if ($response->successful()) {
//             $cities = $response->json(); // Decode JSON into an array
//         } else {
//             // Handle error (e.g., fallback to empty array or log error)
//             $cities = [];
//         }

//         // Pass the data to the view
//         return view('welcome', compact('cities'));
//     }
// }



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CityController extends Controller
{
    public function index()
    {
        // Fetch city data from your API
        $response = Http::get('https://cdnayak2000-qtrip.onrender.com/cities');
        $cities = $response->json();

        // Pass data to the Blade view
        return view('index',compact('cities'));
    }

    public function place($city){
        $url="https://cdnayak2000-qtrip.onrender.com/adventures?city={$city}";
        $response=Http::get($url);
        $adventures=$response->json();
        return view('place',compact('adventures'));
    }

    public function adventure($id)
{
    $url = "https://cdnayak2000-qtrip.onrender.com/adventures/detail/?adventure={$id}";
    $response = Http::get($url);
    $adventure = $response->json();
    // $city = $adventure['city'];

    return view('adventure', compact('adventure'));
}

}
