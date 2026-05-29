<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CKEditorController extends Controller
{
    public $imageService;
    private $path = 'ckeditor/month-';

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function uploadImage(Request $request)
    {
        Log::channel('debug')->warning('file' . json_encode($request->hasFile('upload')));
        $path = $this->path . date('m') . '/';
        $image = $this->imageService->save($request->hasFile('upload'), $path, '', '', $request->file('upload'));
        return response()->json(
            [
                'uploaded' => 1,
                'fileName' => $image,
                'url' => config('app.url').'/storage/'.$image,
            ],
        );
    }
}
