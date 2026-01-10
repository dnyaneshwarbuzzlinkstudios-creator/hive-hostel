<?php

namespace App\Controllers;
use App\Models\CommonModel;

class Home_Dubai extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper(['general','menu']);
        $this->commonModel = new CommonModel();
    }

    public function index(): string
    {
        $data['title'] = 'The Hive Hostels GCC – #1 Student Accommodation in the Middle East';
        $data['meta_description'] = 'Discover premium student accommodation across the Middle East with The Hive Hostels. Fully furnished rooms, modern amenities, and a vibrant student community.';
        $data['presenceCities'] = $this->commonModel->allFetch(
            'aurus_cities',
            ['status' => 'Active'],
            'sorting',   
            'ASC'
        );
    
        return view('hive-dubai/home', $data);
    }
}