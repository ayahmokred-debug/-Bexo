<?php

namespace App\Traits;

trait ImageUploadTrait
{
  protected $image_path = "app/public/images/covers";
  protected $image_width = 400;
  protected $image_height = 400;

  public function uploadImage($img)
  {
    $img_name = $this->imageName($img);
    \Image::make($img)->resize($this->image_width, $this->image_height)->save(storage_path($this->image_path . '/' . $img_name));

    return "/product/images" . $img_name;
  }
  public function imageName($image)
  {
    return time() . '-' . $image->getClientOriginalName();
  }
}
