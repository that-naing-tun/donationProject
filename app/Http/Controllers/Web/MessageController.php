<?php

namespace App\Http\Controllers\Web;

use App\Services\messages;
use Illuminate\Http\Request;
use App\Services\configFiles;
use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    protected $message;
    public function __construct(messages $message)
    {
        parent::__construct($message, false, []);
        $this->message = $message;
    }
}
