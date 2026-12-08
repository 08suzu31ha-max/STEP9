<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use Illuminate\Http\Request;

class SampleController extends Controller
{
    public function showSample()
    {
       $samples = Sample::all();

       return view('sample', compact('samples'));
    }
}