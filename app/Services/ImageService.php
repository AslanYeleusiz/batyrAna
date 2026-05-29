<?php


namespace App\Services;


use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ImageService
{

    public $width;
    public $height;

    public function save($isFile, $path, $dbPhotoName, $photo, $newPhoto)
    {
        if ($isFile) {
            $photo = $this->saveImage($newPhoto, $path, $this->width, $this->height);
            if (empty($photo)) {
                $errors = ['photo' => [__('errors.user.photo_format')]];
                Log::channel('error')->error('Photo format error', $errors);
            }
            $photo = $path . $photo;
        } else {
            if ($dbPhotoName != $photo) {
                $photo = '';
            }
        }

        if ($dbPhotoName && $isFile && ($dbPhotoName != $photo)) {
            if (Storage::exists($dbPhotoName)) {
                Storage::delete($dbPhotoName);
                @unlink($dbPhotoName);
            }
        }
        return $photo;
    }
    public function saveImage($photo, $path, $width = '', $height ='')
    {
        Storage::makeDirectory($path);
        $formatImage = ['jpg', 'jpeg', 'png', 'jfif', 'svg'];

        $format = $photo->getClientOriginalExtension();
        if (in_array(strtolower($format), $formatImage)) {
            $name = time() . Str::random(5) . '.' . strtolower($format);
            $photo->storeAs($path, $name, 'public');
            return $name;
        } else {
            return false;
        }
    }
}
