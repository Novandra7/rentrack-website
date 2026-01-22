<?php

namespace App\Repositories\GlobalSearch;
use Illuminate\Http\Request;

interface GlobalSearchRepositoryInterface
{
    public function search($keyword);
}
