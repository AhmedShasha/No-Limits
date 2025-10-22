<?php

namespace App\Http\Controllers\Core\Backend;

use App\Http\Controllers\Controller;
use App\Jobs\BackupApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{

    private function getCacheIdentifierKey()
    {
        return 'new-backup';
    }

    public function index()
    {
        $backups = Storage::disk('local')->allFiles(config('app.name'));
        $hasRunningBackup = Cache::has($this->getCacheIdentifierKey());
        $jobId = Cache::get($this->getCacheIdentifierKey());

        if (!$jobId || !Bus::findBatch($jobId)){
            Cache::forget($this->getCacheIdentifierKey());
            $hasRunningBackup = false;
        }

        return view('backend.setting.backup', compact('backups', 'hasRunningBackup', 'jobId'));
    }

    public function backup()
    {
        if (Cache::has($this->getCacheIdentifierKey()) && Bus::findBatch(Cache::get($this->getCacheIdentifierKey()))->id)
            return redirect()->back()->withErrors(['message' => 'there are running backup, wait till finished', 'type' => 'danger']);

        $batch = Bus::batch([new BackupApplication()])->finally(function (){
            Cache::forget($this->getCacheIdentifierKey());
        })->name('backup')->onQueue('backup')->dispatch();
        Cache::forever($this->getCacheIdentifierKey(), $batch->id);

        return redirect()->back()->with('success_message', __('backend.your_backup_request_is_under_processing_now'));
    }

    public function download($name)
    {
        $app_name = config('app.name');
        $backup_path = storage_path('app' . DIRECTORY_SEPARATOR . config('app.name') . DIRECTORY_SEPARATOR . $name);
        $backup_name = strtolower($app_name . '_backup_at_' . basename($backup_path));

        $headers = [
            'Content-Type'        => 'application/octet-stream',
            'Content-Disposition' => "attachment; filename=$backup_name",
        ];

        if (file_exists($backup_path)){
            if (File::size($backup_path)/1024/1024 <= 20)
                return response()->download($backup_path, $backup_name);
            else
                return response()->stream(function () use ($backup_path){
                    $fileHandler = fopen($backup_path, 'r');
                    fpassthru($fileHandler);
                }, 200, $headers);
        }

        return redirect()->route('setting.backup')->withErrors(['path' => __('backend.file_not_found')]);
    }

    public function destroy(Request $request)
    {
        $backup_path = storage_path('app' . DIRECTORY_SEPARATOR . config('app.name') . DIRECTORY_SEPARATOR . $request->route('name'));

        $responseMessages = [
            'message' => __('backend.file_not_found'),
            'type'    => 'danger'
        ];

        if (file_exists($backup_path)){
           $status = File::delete($backup_path);
            $responseMessages = [
                'message' => $status ? __('backend.success_operation') : __('backend.failed_operation'),
                'type'    => $status ? 'success' : 'danger'
            ];
        }

        return redirect()->route('setting.backup')->withErrors($responseMessages);

    }

    public function checkBus(Request $request)
    {
        if (!$request->ajax())
            return false;

        if ($batch = Bus::findBatch($request->id)){
            return response()->json(['progress' => $batch->progress(), 'finished' => $batch->finished(), 'status' => true], 200);
        }

        return response()->json('notfound', 404);
    }
}
