<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'Laptop',
            'description' => 'A laptop is a portable computer that combines a screen, keyboard, and internal components into one compact device.',
            'image' => 'https://t4.ftcdn.net/jpg/01/67/28/69/360_F_167286969_iAEAfUY47qQ1SHqf1SyqSYvp0SlofWYF.jpg',

            'name' => 'Smartphone',
            'description' => 'A phone is a portable device used for calling, texting, and accessing the internet. Modern phones, called smartphones, also let you run apps, take photos, and stay connected on the go.',,
            'image' => 'https://image.made-in-china.com/202f0j00VKLhUuQrIWbR/Factory-Supply-S21-Mobile-Phone-Large-Memory-24-48MP-High-Resolution-Cellphone-7-2-Inch-Big-Screen-Dual-SIM-Card-Phone.jpg'


            'name' => 'Laptop',
            'description' => 
            'image' =>


        ];

        return view('portfolio.index', compact('portfolio'));

    }

}