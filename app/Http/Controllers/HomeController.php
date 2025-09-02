<?php

namespace App\Http\Controllers;
use App\Models\AcademicLevels;
use App\Models\Deadline;
use App\Models\Fare;


use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function index (){
        $academic_levels = AcademicLevels::all();
        $deadlines = Deadline::all();
        $fares = Fare::all();
        return view('index', compact('academic_levels', 'deadlines' , 'fares'));
    }

//service pages
public function write_my_thesis() {
$academic_levels = AcademicLevels::all();
$deadlines = Deadline::all();
$fares = Fare::all();
return view('write-my-thesis', compact('academic_levels', 'deadlines', 'fares'));
}

public function buy_thesis_online() {
    $academic_levels = AcademicLevels::all();
    $deadlines = Deadline::all();
    $fares = Fare::all();
    return view('buy-thesis-online', compact('academic_levels', 'deadlines', 'fares'));
}

public function phd_writing_service() {
    $academic_levels = AcademicLevels::all();
    $deadlines = Deadline::all();
    $fares = Fare::all();
    return view('phd-writing-service', compact('academic_levels', 'deadlines', 'fares'));
}

public function phd_thesis_proofreading() {
    $academic_levels = AcademicLevels::all();
    $deadlines = Deadline::all();
    $fares = Fare::all();
    return view('phd-thesis-proofreading', compact('academic_levels', 'deadlines', 'fares'));
}

public function journal_paper_writing() {
    $academic_levels = AcademicLevels::all();
    $deadlines = Deadline::all();
    $fares = Fare::all();
    return view('journal-paper-writing', compact('academic_levels', 'deadlines', 'fares'));
}

public function journal_paper_publication() {
    $academic_levels = AcademicLevels::all();
    $deadlines = Deadline::all();
    $fares = Fare::all();
    return view('journal-paper-publication', compact('academic_levels', 'deadlines', 'fares'));
}


    // Section Pages

    public function about_us (){
        return view('about-us');
    }
    public function reviews (){
        return view('reviews');
    }
    public function sitemap (){
        return view('sitemap');
    }
    public function terms_and_conditions (){
        return view('terms-and-conditions');
    }
    public function return_and_exchange_policy (){
        return view('return-and-exchange-policy');
    }
    public function privacy_policy (){
        return view('privacy-policy');
    }
   
}

