<?php
namespace App\Municipalidad;

use Intervention\Image\ImageManagerStatic as Image;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Storage;

class FileManagement
{
    public static function uploadImage($file,$dir,$width=800, $height=800)
    {   //paso los archivos y el directorio adentro de storage
        // Creamos un objeto Image a partir de Intervention Image
        $image = Image::make($file);

        // Modificar la imagen como lo necesites en tu caso
        $image->widen($width, function ($constraint) {
            $constraint->upsize();
        });

        $image->heighten($height, function ($constraint) {
            $constraint->upsize();
        });

        // Generar un nombre único para la imagen
        $path ="/public/".$dir;

        $name = uniqid() . '.' . $file->getClientOriginalExtension();
        // Guardar la imagen en una ruta determinada
        //$image->save(storage_path('public\noticia_img\ ' . $path));
        Storage::disk('public')->put($dir.$name, $image->encode());
        // Respuesta, por ejemplo, un mensaje de éxito
        return $name;
    }

    public static function deleteImg( $name, $dir) {
        return Storage::delete("/public/".$dir.$name);

    }
    public static function uploadFile($file,$name, $dir) {
        $path ="/public/".$dir;
        // El prefijo viene de lo que escribe el usuario (ej. título "123/2026" o "N°5 #1"):
        // "/" crea subcarpetas, "#", "?" y "%" rompen la URL, y en Linux algunos
        // caracteres no se guardan igual que en Windows. Se normaliza a un slug.
        $name = Str::slug($name, '-');
        $name = ($name !== '' ? $name . '-' : '') . uniqid() . '.' . strtolower($file->getClientOriginalExtension());
        // Disco "public" (storage/app/public): crea carpetas 0755 y archivos 0644.
        // Con el disco por defecto ("local") las carpetas nuevas quedaban 0700 y el
        // servidor web no podía leer los PDF (404) aunque el archivo existiera.
        $saved = Storage::disk('public')->putFileAs($dir, $file, $name);
        if ($saved === false) {
            throw new \RuntimeException("No se pudo guardar el archivo en {$path}{$name}");
        }
        return $name;
    }
    public static function deleteFile($name, $dir) {
        return Storage::delete("/public/".$dir.$name);

    }
}
