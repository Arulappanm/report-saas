<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    public function showForm()
    {
        return view('upload');
    }

    public function handleUpload(Request $request)
    {
        // 1. Validate file
        $request->validate([
            'data_file' => 'required|file|mimes:csv,txt,xls,xlsx|max:20480', // 20MB
        ]);

        // 2. Store temporarily
        $path = $request->file('data_file')->store('tmp');
        $fullPath = storage_path('app/' . $path);

        // 3. SIMPLE PROCESSING: count lines if CSV/TXT
        $lineCount = 0;
        $ext = strtolower($request->file('data_file')->getClientOriginalExtension());

        if (in_array($ext, ['csv', 'txt'])) {
            $lines = file($fullPath, FILE_SKIP_EMPTY_LINES);
            $lineCount = count($lines);
        }

        // 4. AUTO-DELETE
        Storage::delete($path);

        // 5. Message
        $message = $lineCount > 0
            ? "File processed successfully. Lines counted: {$lineCount}. The file has been deleted from our server."
            : "File processed successfully. The file has been deleted from our server.";

        return redirect()
            ->route('upload.form')
            ->with('status', $message);
    }
}
