<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            "title" => "Happy Family Dental Clinic"
        ];
        return view('frontend/home',$data);
    }
    public function about_us(): string
    {
        $data = [
            "title" => "About | Happy Family Dental Clinic"
        ];
        return view('frontend/about-us',$data);
    }

    public function about_us_demo(): string
    {
        $data = [
            "title" => "About Us Demo | Happy Family Dental Clinic"
        ];
        return view('frontend/about-us-demo', $data);
    }

    public function contact_us(): string
    {
        $data = [
            "title" => "Contact | Happy Family Dental Clinic"
        ];
        return view('frontend/contact-us',$data);
    }
    public function kids_dentistry(): string
    {
        $data = [
            "title" => "Kids Dentistry | Happy Family Dental Clinic"
        ];
        return view('frontend/services/kids-dentistry', $data);
    }

    public function family_dentistry(): string
    {
        $data = [
            "title" => "Family Dentistry | Happy Family Dental Clinic"
        ];
        return view('frontend/services/family-dentistry', $data);
    }

    public function orthodontics(): string
    {
        $data = [
            "title" => "Orthodontics | Happy Family Dental Clinic"
        ];
        return view('frontend/services/orthodontics', $data);
    }

    public function laser_tongue_tie_surgery(): string
    {
        $data = [
            "title" => "Laser Tongue Tie Surgery | Happy Family Dental Clinic"
        ];
        return view('frontend/services/laser-tongue-tie-surgery', $data);
    }
}
