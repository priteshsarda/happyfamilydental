<?php

namespace App\Controllers;

use Config\Services;

class Home extends BaseController
{
    private const CONTACT_FORM_RECIPIENT = 'happykiddentalclinic@gmail.com';
    private const CONTACT_FORM_SENDER = 'happykiddentalclinic@gmail.com';
    private const CONTACT_FORM_SENDER_NAME = 'Happy Family Dental Clinic';

    private function buildSeoData(array $overrides = []): array
    {
        $defaults = [
            'title' => 'Happy Family Dental Clinic | Kids & Family Dentist in Pune',
            'metaDescription' => 'Happy Family Dental Clinic offers kids dentistry, family dentistry, orthodontics, braces, and laser tongue tie treatment across Kharadi, Hadapsar, and Keshav Nagar in Pune.',
            'metaKeywords' => 'dentist in Pune, kids dentist Pune, family dentist Pune, orthodontist Pune, braces treatment Pune, tongue tie treatment Pune',
            'canonicalUrl' => base_url('/'),
            'metaRobots' => 'index, follow',
            'ogType' => 'website',
            'ogImage' => base_url('assets/frontend/images/logo/logo.webp'),
            'ogImageAlt' => 'Happy Family Dental Clinic logo',
            'twitterCard' => 'summary_large_image',
            'ogLocale' => 'en_IN',
        ];

        return array_merge($defaults, $overrides);
    }

    public function index(): string
    {
        $data = $this->buildSeoData([
            'title' => 'Happy Family Dental Clinic | Kids, Family & Braces Dentist in Pune',
            'metaDescription' => 'Visit Happy Family Dental Clinic for kids dentistry, family dental care, braces, orthodontics, and laser tongue tie treatment in Kharadi, Hadapsar, and Keshav Nagar, Pune.',
            'metaKeywords' => 'Happy Family Dental Clinic, dentist in Pune, kids dentist Pune, family dental clinic Pune, braces treatment Pune, orthodontics Pune',
            'canonicalUrl' => base_url('/'),
        ]);

        return view('frontend/home', $data);
    }

    public function about_us(): string
    {
        $data = $this->buildSeoData([
            'title' => 'About Us | Happy Family Dental Clinic Pune',
            'metaDescription' => 'Learn about Happy Family Dental Clinic, our patient-first approach, and our experienced team providing modern dental care for kids and adults in Pune.',
            'metaKeywords' => 'about Happy Family Dental Clinic, dental clinic Pune, family dentist Pune, pediatric dentist Pune',
            'canonicalUrl' => base_url('about-us'),
        ]);

        return view('frontend/about-us', $data);
    }

    public function about_us_demo(): string
    {
        $data = $this->buildSeoData([
            'title' => 'About Us Demo | Happy Family Dental Clinic',
            'metaDescription' => 'Preview version of the Happy Family Dental Clinic about page.',
            'metaKeywords' => '',
            'canonicalUrl' => base_url('about-us-demo'),
            'metaRobots' => 'noindex, nofollow',
        ]);

        return view('frontend/about-us-demo', $data);
    }

    public function contact_us(): string
    {
        $data = $this->buildSeoData([
            'title' => 'Contact Us | Happy Family Dental Clinic Pune',
            'metaDescription' => 'Contact Happy Family Dental Clinic for appointments, directions, and treatment questions. Visit our Pune clinics in Kharadi, Hadapsar, and Keshav Nagar.',
            'metaKeywords' => 'contact dentist Pune, dental appointment Pune, Kharadi dentist, Hadapsar dentist, Keshav Nagar dentist',
            'canonicalUrl' => base_url('contact'),
        ]);

        return view('frontend/contact-us', $data);
    }

    public function submit_contact()
    {
        $rules = [
            'name'    => 'required|min_length[2]|max_length[120]',
            'phone'   => 'required|min_length[10]|max_length[20]',
            'email'   => 'permit_empty|valid_email|max_length[120]',
            'message' => 'permit_empty|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('contact') . '#contact-booking')
                ->withInput()
                ->with('contact_error', implode(' ', $this->validator->getErrors()));
        }

        $name = trim((string) $this->request->getPost('name'));
        $phone = trim((string) $this->request->getPost('phone'));
        $email = trim((string) $this->request->getPost('email'));
        $message = trim((string) $this->request->getPost('message'));

        $emailService = Services::email();
        $body = "New contact form enquiry\n\n"
            . "Name: {$name}\n"
            . "Phone: {$phone}\n"
            . 'Email: ' . ($email !== '' ? $email : 'Not provided') . "\n\n"
            . "Message:\n"
            . ($message !== '' ? $message : 'No message provided.');

        $emailService->setTo(self::CONTACT_FORM_RECIPIENT);
        $emailService->setFrom(self::CONTACT_FORM_SENDER, self::CONTACT_FORM_SENDER_NAME);
        if ($email !== '') {
            $emailService->setReplyTo($email, $name);
        }
        $emailService->setSubject('New contact enquiry from Happy Family Dental website');
        $emailService->setMessage($body);

        if (! $emailService->send()) {
            log_message('error', 'Contact form email failed: {error}', [
                'error' => print_r($emailService->printDebugger(['headers']), true),
            ]);

            return redirect()->to(base_url('contact') . '#contact-booking')
                ->withInput()
                ->with('contact_error', 'We could not send your request right now. Please try again or call the clinic directly.');
        }

        return redirect()->to(base_url('contact') . '#contact-booking')
            ->with('contact_success', 'Your request has been sent successfully. Our team will contact you shortly.');
    }
    public function kids_dentistry(): string
    {
        $data = $this->buildSeoData([
            'title' => 'Kids Dentistry in Pune | Happy Family Dental Clinic',
            'metaDescription' => 'Explore gentle kids dentistry in Pune with preventive care, checkups, habit counseling, and child-friendly treatment at Happy Family Dental Clinic.',
            'metaKeywords' => 'kids dentistry Pune, pediatric dentist Pune, child dentist Pune, preventive dental care for kids',
            'canonicalUrl' => base_url('services/kids-dentistry'),
        ]);

        return view('frontend/services/kids-dentistry', $data);
    }

    public function family_dentistry(): string
    {
        $data = $this->buildSeoData([
            'title' => 'Family Dentistry in Pune | Happy Family Dental Clinic',
            'metaDescription' => 'Get family dentistry in Pune for children and adults, including cleanings, restorations, smile care, and routine dental treatment at Happy Family Dental Clinic.',
            'metaKeywords' => 'family dentistry Pune, family dentist Pune, dental clinic for adults and kids Pune',
            'canonicalUrl' => base_url('services/family-dentistry'),
        ]);

        return view('frontend/services/family-dentistry', $data);
    }

    public function orthodontics(): string
    {
        $data = $this->buildSeoData([
            'title' => 'Orthodontics and Braces in Pune | Happy Family Dental Clinic',
            'metaDescription' => 'Discover orthodontics and braces treatment in Pune for children, teens, and adults with smile alignment care at Happy Family Dental Clinic.',
            'metaKeywords' => 'orthodontics Pune, braces treatment Pune, teeth alignment Pune, orthodontist Pune',
            'canonicalUrl' => base_url('services/orthodontics'),
        ]);

        return view('frontend/services/orthodontics', $data);
    }

    public function laser_tongue_tie_surgery(): string
    {
        $data = $this->buildSeoData([
            'title' => 'Laser Tongue Tie Surgery in Pune | Happy Family Dental Clinic',
            'metaDescription' => 'Learn about laser tongue tie surgery in Pune with focused evaluation, child-friendly care, and follow-up support at Happy Family Dental Clinic.',
            'metaKeywords' => 'laser tongue tie surgery Pune, tongue tie treatment Pune, lip tie treatment Pune',
            'canonicalUrl' => base_url('services/laser-tongue-tie-surgery'),
        ]);

        return view('frontend/services/laser-tongue-tie-surgery', $data);
    }
}
