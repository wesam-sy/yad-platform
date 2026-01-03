<?php

return [

    /* ========= Meta ========= */
    'meta_title' => 'Available Projects for Donation',

    /* ========= Hero ========= */
    'hero' => [
        'title'    => 'Available Projects for Donation',
        'subtitle' => 'Browse and filter projects and choose the one you want to support.',
    ],

    /* ========= Filters ========= */
    'filters' => [
        'toggle' => 'Filters',
        'active_title' => 'Active filters applied',
        'all' => 'All',

        'q' => [
            'label' => 'Search',
            'ph'    => 'Search by project name or description',
        ],

        'project_type' => [
            'label' => 'Project Type',
        ],

        'status' => [
            'label' => 'Project Status',
            'active_all' => 'All active statuses',
            'planned'    => 'Planned',
            'in_progress'=> 'In Progress',
            'completed'  => 'Completed',
        ],

        'requested_type' => [
            'label'   => 'Request Type',
            'money'   => 'Financial Support',
            'tools'   => 'Tools',
            'training'=> 'Training',
            'mixed'   => 'Mixed',
        ],

        'urgency' => [
            'label'  => 'Urgency',
            'high'   => 'High',
            'medium' => 'Medium',
            'low'    => 'Low',
        ],

        'location' => [
            'label' => 'Location',
            'ph'    => 'Example: Sana’a, Aden...',
        ],

        'min_budget' => [
            'label' => 'Minimum Budget',
        ],

        'max_budget' => [
            'label' => 'Maximum Budget',
        ],

        'sort' => [
            'label' => 'Sort By',
            'latest'       => 'Latest',
            'most_needed'  => 'Most Needed',
            'most_funded'  => 'Most Funded',
        ],

        'apply' => 'Apply',
        'clear' => 'Clear',
    ],

    /* ========= Projects List ========= */
    'list' => [
        'aria' => 'Projects list',
    ],

    /* ========= Project Card ========= */
    'card' => [
        'view_project_aria' => 'View project :name',
        'image_alt' => 'Image of project :name',
        'no_image'  => 'No image available',

        'location' => 'Location',
        'target'   => 'Target',
        'raised'   => 'Raised',
        'progress_aria' => 'Donation progress',

        'details'    => 'View Details',
        'donate_now' => 'Donate Now',
    ],

    /* ========= Common ========= */
    'common' => [
        'small_project' => 'Small Project',
    ],

    /* ========= Empty State ========= */
    'empty' => [
        'title' => 'No matching projects found',
        'desc'  => 'Try adjusting or clearing the filters to see all projects.',
        'view_all' => 'View all projects',
    ],

];