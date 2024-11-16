<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainFeaturesController extends Controller
{
    public function showMainFeatures(){
        return view('pages.static.mainFeatures');
    }
}
