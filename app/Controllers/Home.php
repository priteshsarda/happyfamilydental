<?php

namespace App\Controllers;

use Config\Services;

class Home extends BaseController
{
    private const CONTACT_FORM_RECIPIENT = 'happykiddentalclinic@gmail.com';
    private const CONTACT_FORM_SENDER = 'happykiddentalclinic@gmail.com';
    private const CONTACT_FORM_SENDER_NAME = 'Happy Family Dental Clinic';

    public function index(): string
    {
        $data = [
            "title" => "Happy Family Dental Clinic"
        ];
        return view('frontend/home', $data);
    }
    public function about_us(): string
    {
        $data = [
            "title" => "About | Happy Family Dental Clinic"
        ];
        return view('frontend/about-us', $data);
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
