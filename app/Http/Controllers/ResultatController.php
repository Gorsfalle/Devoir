<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResultatController extends Controller
{
    public function index(Request $request)
    {

        $notes = [

            ['nom'=>'Aicha Saoudi','note'=>19],
            ['nom'=>'Mohamed Rami','note'=>17],
            ['nom'=>'Mohamed Alaoui','note'=>16],
            ['nom'=>'Ahmed Bennani','note'=>14],
            ['nom'=>'Noura Tazi','note'=>14],
            ['nom'=>'Samir Rhaoussi','note'=>13],
            ['nom'=>'Aicha Siraj','note'=>10],
            ['nom'=>'Samia Hakim','note'=>9],

        ];

        $search = $request->nom;

        if($search){

            $notes = array_filter($notes,function($item) use ($search){

                return str_contains(
                    strtolower($item['nom']),
                    strtolower($search)
                );

            });

        }

        return view('resultat',compact('notes'));

    }
}