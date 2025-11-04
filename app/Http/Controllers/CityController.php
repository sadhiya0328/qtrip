<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CityController extends Controller
{
    public function loadCityData()
    {
        // Fetch data from the API endpoint
        $response = Http::get('https://cdnayak2000-qtrip.onrender.com/cities');

        // Check if the request was successful
        if ($response->successful()) {
            $cities = $response->json(); // Decode JSON into an array
        } else {
            // Handle error (e.g., fallback to empty array or log error)
            $cities = [];
        }

        // Pass the data to the view
        return view('dashboard', compact('cities'));
    }
    public function place($city){
        $response = Http::get("https://cdnayak2000-qtrip.onrender.com/adventures?city={$city}");
        if($response->successful()){
            $places=$response->json();
        } else {
            $places=[];
        }
       return view('place', compact('places', 'city'));   //Creates an array like:['places'=> $places, 'city' => $city]
    }
      public function details($id)
    {
        $response = Http::get("https://cdnayak2000-qtrip.onrender.com/adventures/detail/?adventure={$id}");
        if ($response->successful()) {
            $details = $response->json();
        } else {
            $details = [];
        }

        return view('details', compact('details'));
    }

}