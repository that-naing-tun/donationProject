<?php

namespace App\Http\Controllers\Web\Admin;

use App\Services\medias;
use App\Http\Controllers\Controller;

class MediaController extends Controller
{
    protected $mediaService;
    public function __construct(medias $mediaService)
    {
        parent::__construct($mediaService);
        $this->mediaService = $mediaService;
    }
}
