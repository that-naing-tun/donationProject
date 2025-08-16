<?php

namespace App\Services;

use App\Repositories\charityRepository;
class charity extends common
{
    protected $charity_userRepository;

    public function __construct(charityRepository $charity_userRepository)
    {
        parent::__construct($charity_userRepository);
        $this->charity_userRepository = $charity_userRepository;
    }

    public function filterByName(?string $search, array $relations = [], int $perPage = 10)
    {
        $query = $this->getModel()->newQuery(); // ✅ now using getModel()

        if (!empty($relations)) {
            $query->with($relations);
        }

        if (!empty($search)) {
            $query->where('name', 'LIKE', $search . '%');
        }

        return $query->paginate($perPage)->withQueryString();
}


}
