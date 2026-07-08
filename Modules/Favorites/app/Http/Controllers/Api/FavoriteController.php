<?php

namespace Modules\Favorites\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Core\Http\Controllers\Api\BaseApiController;
use Modules\Favorites\Http\Requests\ToggleFavoriteRequest;
use Modules\Favorites\Http\Resources\FavoriteResource;
use Modules\Favorites\Services\FavoriteService;

class FavoriteController extends BaseApiController
{
    public function __construct(protected FavoriteService $favorites) {}

    public function index(Request $request)
    {
        return api_success(FavoriteResource::collection($this->favorites->list($request->user())));
    }

    public function toggle(ToggleFavoriteRequest $request)
    {
        $modelClass = config('favorites.morphables')[$request->string('type')->value()];

        $favoriteable = $modelClass::findOrFail($request->integer('id'));

        $added = $this->favorites->toggle($request->user(), $favoriteable);

        return api_success(['favorited' => $added], $added ? __('Added to favorites.') : __('Removed from favorites.'));
    }
}
