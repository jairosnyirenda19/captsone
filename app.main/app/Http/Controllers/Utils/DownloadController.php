<?php

namespace App\Http\Controllers\Utils;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function __invoke(Request $request)
    {
        if(!$request->has('file'))
            abort(404);
        
        $hash = $request->input('file');
        $meta = json_decode(\Illuminate\Support\Facades\Crypt::decrypt($hash));
        $filename = $meta?->filename;
        $disk = $meta?->disk ?? NULL;
        $path = $meta?->path;
        $mode = $meta?->mode;
        
        if(!Storage::disk($disk ?? env('FILESYSTEM_DISK'))->exists($path))
            abort(404);

        if($disk != "s3")
            return response()->download($path, $filename);

        return s3FileDownload($path, $filename);
    }
}