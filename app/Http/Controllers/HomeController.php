<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\AdmitCard;
use App\Models\Scholarship;

class HomeController extends Controller
{
    public function index()
    {
        
        $jobs = Job::latest()->get();

        
        $admitCards = AdmitCard::latest()->get();

        
        $scholarships = Scholarship::latest()->get();

        return view('home', compact(
            'jobs',
            'admitCards',
            'scholarships'
        ));
    }
}