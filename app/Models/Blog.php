<?php

namespace App\Models;

use Illuminate\Support\Facades\File;

class Blog
{
    public static function getAll(){
    $files = File::files(resource_path("blogs"));
    return array_map(function ($file) {
            return $file->getContents();
        }, $files);

    }

    public static function findBlog($slug){
    $filename =  $slug;
    $path = resource_path("blogs/{$filename}.html");
    
    if(!file_exists($path)){
        return null;
    };

    $blog = cache() -> remember($slug, 60, function() use ($path){
        return file_get_contents($path);
    });
    return $blog;
}
};