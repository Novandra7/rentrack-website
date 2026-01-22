<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\GlobalSearch\GlobalSearchRepositoryInterface;
use App\Helpers\ApiResponse;

use Throwable;

class SearchController extends Controller
{
    protected $globalSearchRepository;

    public function __construct(GlobalSearchRepositoryInterface $globalSearchRepository)
    {
        $this->globalSearchRepository = $globalSearchRepository;
    }

    public function index(Request $request) {

        $validator = Validator::make(['keyword' => $request->route('keyword')], [
            'keyword' => 'required|string|min:1|max:100|regex:/^[a-zA-Z0-9\s\-]+$/',
        ]);

        if ($validator->fails()) {
            return ApiResponse::rollback(null, $validator->errors()->all(), 422);
        }

        $safeKeyword = e($request->keyword);

        return $this->globalSearchRepository->search($safeKeyword);
    }
}
