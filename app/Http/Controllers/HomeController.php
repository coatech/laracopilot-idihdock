<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $features = [
            [
                'title' => 'Advanced Analytics',
                'description' => 'Get deep insights into your business performance with real-time analytics, custom reports, and predictive modeling.',
                'icon' => 'chart-line',
                'color' => 'blue'
            ],
            [
                'title' => 'Enterprise Security',
                'description' => 'Comprehensive security solution with encryption, compliance monitoring, and threat detection.',
                'icon' => 'shield-check',
                'color' => 'green'
            ],
            [
                'title' => 'Automated Workflows',
                'description' => 'Streamline your operations with automated workflows that integrate seamlessly with your existing systems.',
                'icon' => 'cog',
                'color' => 'purple'
            ],
            [
                'title' => 'Customer Support',
                'description' => 'Provide exceptional customer support with our integrated helpdesk and knowledge base system.',
                'icon' => 'support',
                'color' => 'orange'
            ]
        ];

        $testimonials = [
            [
                'name' => 'John Smith',
                'position' => 'CEO, TechCorp',
                'quote' => 'This platform has transformed our business operations. The analytics tools alone have saved us hundreds of hours each month.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20business%20man%20headshot%20modern%20corporate%20clean%20minimalist/400/400'
            ],
            [
                'name' => 'Sarah Johnson',
                'position' => 'Marketing Director, Global Solutions',
                'quote' => 'The customer support features have significantly improved our client satisfaction scores. It\'s a game-changer for our team.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20business%20woman%20headshot%20modern%20corporate%20clean%20minimalist/400/400'
            ]
        ];

        return view('welcome', compact('features', 'testimonials'));
    }

    public function about()
    {
        $team = [
            [
                'name' => 'Michael Chen',
                'position' => 'Founder & CEO',
                'bio' => 'Michael founded the company with a vision to revolutionize business operations through technology.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20business%20man%20headshot%20modern%20corporate%20clean%20minimalist/400/400'
            ],
            [
                'name' => 'Emily Rodriguez',
                'position' => 'Chief Technology Officer',
                'bio' => 'Emily leads our technical team, ensuring our platform remains at the forefront of innovation.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20business%20woman%20headshot%20modern%20corporate%20clean%20minimalist/400/400'
            ],
            [
                'name' => 'David Kim',
                'position' => 'Head of Product',
                'bio' => 'David oversees product development, ensuring our solutions meet the evolving needs of our customers.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20business%20man%20headshot%20modern%20corporate%20clean%20minimalist/400/400'
            ]
        ];

        return view('about', compact('team'));
    }

    public function services()
    {
        $services = [
            [
                'title' => 'Business Analytics',
                'description' => 'Gain actionable insights with our comprehensive analytics platform. Track key metrics, visualize trends, and make data-driven decisions.',
                'icon' => 'chart-bar',
                'color' => 'blue',
                'features' => [
                    'Real-time data processing',
                    'Custom dashboard creation',
                    'Predictive analytics',
                    'Export capabilities'
                ]
            ],
            [
                'title' => 'Security Solutions',
                'description' => 'Protect your business with our enterprise-grade security suite. Implement encryption, monitor compliance, and detect threats in real-time.',
                'icon' => 'shield-check',
                'color' => 'green',
                'features' => [
                    '256-bit encryption',
                    'Compliance monitoring',
                    'Threat detection',
                    'Incident response'
                ]
            ],
            [
                'title' => 'Workflow Automation',
                'description' => 'Streamline your operations with our powerful automation tools. Create custom workflows that integrate with your existing systems.',
                'icon' => 'cog',
                'color' => 'purple',
                'features' => [
                    'Visual workflow designer',
                    'System integration',
                    'Error handling',
                    'Audit trails'
                ]
            ]
        ];

        return view('services', compact('services'));
    }

    public function contact()
    {
        return view('contact');
    }
}