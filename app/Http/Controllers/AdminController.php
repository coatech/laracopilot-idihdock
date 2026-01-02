<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'total_users' => 1245,
            'active_subscriptions' => 872,
            'revenue' => 45230,
            'conversion_rate' => 3.8
        ];

        $recentActivity = [
            ['user' => 'John Smith', 'action' => 'Created new project', 'time' => '2 hours ago'],
            ['user' => 'Sarah Johnson', 'action' => 'Updated profile', 'time' => '5 hours ago'],
            ['user' => 'Michael Chen', 'action' => 'Added new team member', 'time' => '1 day ago'],
            ['user' => 'Emily Rodriguez', 'action' => 'Processed payment', 'time' => '2 days ago']
        ];

        $chartData = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => [12000, 15000, 18000, 22000, 25000, 28000],
                    'backgroundColor' => 'rgba(59, 130, 246, 0.2)',
                    'borderColor' => 'rgba(59, 130, 246, 1)',
                    'borderWidth' => 2
                ],
                [
                    'label' => 'Users',
                    'data' => [800, 950, 1100, 1300, 1500, 1700],
                    'backgroundColor' => 'rgba(34, 197, 94, 0.2)',
                    'borderColor' => 'rgba(34, 197, 94, 1)',
                    'borderWidth' => 2
                ]
            ]
        ];

        return view('admin.dashboard', compact('stats', 'recentActivity', 'chartData'));
    }

    public function products()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $products = [
            [
                'id' => 1,
                'name' => 'Premium Analytics Suite',
                'category' => 'Software',
                'price' => 99.99,
                'stock' => 50,
                'status' => 'Active'
            ],
            [
                'id' => 2,
                'name' => 'Enterprise Security Package',
                'category' => 'Services',
                'price' => 299.99,
                'stock' => 25,
                'status' => 'Active'
            ],
            [
                'id' => 3,
                'name' => 'Workflow Automation Tool',
                'category' => 'Software',
                'price' => 149.99,
                'stock' => 30,
                'status' => 'Active'
            ],
            [
                'id' => 4,
                'name' => 'Custom Development',
                'category' => 'Services',
                'price' => 499.99,
                'stock' => 10,
                'status' => 'Active'
            ],
            [
                'id' => 5,
                'name' => 'Basic Support Package',
                'category' => 'Services',
                'price' => 49.99,
                'stock' => 100,
                'status' => 'Active'
            ]
        ];

        return view('admin.products', compact('products'));
    }

    public function orders()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $orders = [
            [
                'id' => 1001,
                'customer' => 'John Smith',
                'product' => 'Premium Analytics Suite',
                'date' => '2023-05-15',
                'status' => 'Completed',
                'amount' => 99.99
            ],
            [
                'id' => 1002,
                'customer' => 'Sarah Johnson',
                'product' => 'Enterprise Security Package',
                'date' => '2023-05-18',
                'status' => 'Processing',
                'amount' => 299.99
            ],
            [
                'id' => 1003,
                'customer' => 'Michael Chen',
                'product' => 'Workflow Automation Tool',
                'date' => '2023-05-20',
                'status' => 'Shipped',
                'amount' => 149.99
            ],
            [
                'id' => 1004,
                'customer' => 'Emily Rodriguez',
                'product' => 'Custom Development',
                'date' => '2023-05-22',
                'status' => 'Completed',
                'amount' => 499.99
            ],
            [
                'id' => 1005,
                'customer' => 'David Kim',
                'product' => 'Basic Support Package',
                'date' => '2023-05-25',
                'status' => 'Pending',
                'amount' => 49.99
            ]
        ];

        return view('admin.orders', compact('orders'));
    }

    public function customers()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $customers = [
            [
                'id' => 1,
                'name' => 'John Smith',
                'email' => 'john.smith@example.com',
                'phone' => '(555) 123-4567',
                'company' => 'TechCorp',
                'status' => 'Active'
            ],
            [
                'id' => 2,
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@example.com',
                'phone' => '(555) 234-5678',
                'company' => 'Global Solutions',
                'status' => 'Active'
            ],
            [
                'id' => 3,
                'name' => 'Michael Chen',
                'email' => 'michael.chen@example.com',
                'phone' => '(555) 345-6789',
                'company' => 'Innovatech',
                'status' => 'Active'
            ],
            [
                'id' => 4,
                'name' => 'Emily Rodriguez',
                'email' => 'emily.rodriguez@example.com',
                'phone' => '(555) 456-7890',
                'company' => 'NextGen Systems',
                'status' => 'Active'
            ],
            [
                'id' => 5,
                'name' => 'David Kim',
                'email' => 'david.kim@example.com',
                'phone' => '(555) 567-8901',
                'company' => 'FutureWorks',
                'status' => 'Active'
            ]
        ];

        return view('admin.customers', compact('customers'));
    }

    public function settings()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $settings = [
            'company_name' => 'Business Solutions Inc.',
            'company_email' => 'info@businesssolutions.com',
            'company_phone' => '(555) 123-4567',
            'address' => '123 Business Street, Suite 100, New York, NY 10001',
            'timezone' => 'America/New_York',
            'currency' => 'USD',
            'tax_rate' => 8.875,
            'maintenance_mode' => false
        ];

        return view('admin.settings', compact('settings'));
    }
}