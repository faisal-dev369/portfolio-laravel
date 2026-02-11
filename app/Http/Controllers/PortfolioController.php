<?php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = [
            [
                'title' => 'Portfolio Website',
                'tech'  => 'Laravel, Blade, Tailwind',
                'live'  => '#',
                'code'  => '#',
            ],
            [
                'title' => 'E-commerce System',
                'tech'  => 'Laravel, Admin Panel, Payment',
                'live'  => '#',
                'code'  => '#',
            ],
            [
                'title' => 'REST API Project',
                'tech'  => 'Laravel API, Auth',
                'live'  => '#',
                'code'  => '#',
            ],
        ];

        return view('home', compact('projects'));
    }
}
