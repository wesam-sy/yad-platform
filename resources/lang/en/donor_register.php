<?php

return [

    'title' => 'New Donor Registration',

    'form' => [
        'name' => 'Full Name',
        'email' => 'Email Address',
        'phone' => 'Phone Number',
        'national_id' => 'National ID',
        'address' => 'Address',
        'preferred_donation_type' => 'Preferred Donation Type',
        'preferred_placeholder' => '-- Select --',

        'types' => [
            'project'   => 'Support a Small Project',
            'emergency' => 'Emergency Cases',
            'tools'     => 'Tools / Equipment',
            'training'  => 'Training Courses',
            'monthly'   => 'Monthly Donation',
        ],

        'recurring' => 'I want to make my donations recurring / monthly',

        'notes' => 'Additional Notes (optional)',

        'password' => 'Password',
        'password_confirmation' => 'Confirm Password',

        'submit' => 'Register as a Donor',
    ],

];