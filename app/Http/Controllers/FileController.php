<?php

namespace App\Http\Controllers;

use App\Helpers\FileHelper;
use Illuminate\Http\Request;

class FileController extends Controller
{
    //
    public function uploadFile(Request $request)
    {
        $request->validate(['file' => 'required|file|max:10240']); // 10MB max size
        $path = $request->file('file')->store('uploads', 'public');
        $fileSize = $request->file('file')->getSize();
        $formattedFileSize = FileHelper::formatFileSize($fileSize);


        return response()->json(['filename' => $request->file('file')->getClientOriginalName(), 'path' => $path, 'file_size' => $formattedFileSize]);
    }

}
