<?php

namespace Modules\Pages\Http\Controllers\Api;

use Modules\Core\Http\Controllers\Api\BaseApiController;
use Modules\Pages\Http\Resources\PageResource;
use Modules\Pages\Models\Page;

class PageController extends BaseApiController
{
    public function index()
    {
        return api_success(PageResource::collection(Page::where('is_active', true)->get()));
    }

    public function show(string $key)
    {
        $page = Page::where('key', $key)->where('is_active', true)->first();

        if (! $page) {
            return api_not_found(__('Page not found.'));
        }

        return api_success(new PageResource($page));
    }
}
