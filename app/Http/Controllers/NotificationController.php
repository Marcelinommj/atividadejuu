<?php

namespace App\Http\Controllers;

//use App\Service\NotificationService; //1. Importamos o serviço

use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller {

    //2. Criamos o método que usará o serviço
    public function notify(NotificationService $service) {
    //3. Usamos o servilo e retornamos o resultado
    return $service->send("Marcelino", "Sua compra foi confirmada!");    
    }

}

