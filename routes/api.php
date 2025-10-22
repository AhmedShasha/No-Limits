<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('convert/2231796854814135689', function (Request $request){

    $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
        'translation_file' => ['required', 'file', 'mimes:csv'],
        'separator'        => ['sometimes', 'in:.,:']
    ]);

    if($validator->fails()){
        return response()->json([
            'status'  => 'fail',
            'message' => 'validation error',
            'errors'  => $validator->errors()
        ], 422);
    }

    $prepareTime = function ($time) use($request){
      
        $parts = explode($request->input('separator', '.'), $time, 3);
        return sprintf('%02d:%02d:%02d', isset($parts[2]) ? $parts[0] : 0, isset($parts[1]) ? $parts[0] : 0, isset($parts[2]) ? $parts[2] : (isset($parts[1]) ? $parts[1] : ($parts[0] ?? 0)));
    };

    $handler = fopen($request->file('translation_file')->getRealPath(), 'r');
    $handler2 = fopen($request->file('translation_file')->getRealPath(), 'r');
    $writer  = fopen(public_path('new_translation_file.Srt'), 'w+');

    fgetcsv($handler2); //row 1

    $count = 0;
    $isStart = true;
    while (($row = fgetcsv($handler)) !== false){

        $nextRow = fgetcsv($handler2); //second row

        
        $newTimeRow1 = $prepareTime($row[0]);
     

        $newTimeRow2 = isset($nextRow[0]) ? $prepareTime($nextRow[0]) : \Illuminate\Support\Carbon::parse($newTimeRow1)->addSeconds(3)->format('H:i:s');


      if (!$isStart){
            fwrite($writer, "\n");
            fwrite($writer, "\n");
        }
        fwrite($writer, ++$count);
        fwrite($writer, "\n");
        fwrite($writer, ($isStart ? '00:00:00' : $newTimeRow1).',000 --> ' . ($newTimeRow2 . ',000'));
        fwrite($writer, "\n");
        fwrite($writer, $row[1]);
       
     

        $isStart = false;
    }

    fclose($handler);
    fclose($handler2);
    fclose($writer);


    return response()->download(public_path('new_translation_file.Srt'), 'new_translation_file.Srt');
});
