<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\Student;

class ApiController extends Controller
{
    public function fetchData()
    {
        // login
        $login = Http::post('https://quiztoxml.ucas.edu.ps/api/login', [
            'username' => 'mohmaed saqallah',
            'password' => '161410$322819',
        ]);

        $data = $login->json();

        $token = $data['token'];
        $user_id = $data['user_id'];

        // get table
        $response = Http::post('https://quiztoxml.ucas.edu.ps/api/get-table', [
            'token' => $token,
            'user_id' => $user_id,
        ]);

        $students = $response->json();

        foreach ($students as $s) {
            Student::create([
                'name' => $s['name'] ?? '',
                'email' => $s['email'] ?? '',
                'course' => $s['course'] ?? '',
            ]);
        }

        return "تم حفظ البيانات ✅";
    }
}