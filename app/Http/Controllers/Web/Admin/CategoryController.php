<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Category;
use App\Services\categories;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    protected $categoryService;
    protected $requestType;
    protected array $searchFields = ['name'];
    public function __construct(categories $categoryService)
    {
        parent::__construct($categoryService,false,[],[],$this->searchFields);
        $this->categoryService = $categoryService;
    }
}
