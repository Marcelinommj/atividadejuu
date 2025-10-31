<?php

namespace App\Http\Controllers;

use App\Services\GreetingService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(GreetingService $greeter) {
        $user = "Marcelino";
        $greetingMessage = $greeter->getGreeting();

        return "Olá, {$user}! Tenho um(a) ótimo(a) {$greetingMessage}";
    }
}
