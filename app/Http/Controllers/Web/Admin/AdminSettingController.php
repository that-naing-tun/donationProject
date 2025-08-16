<?php
namespace App\Http\Controllers\Web\Admin;

use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class AdminSettingController
{
    public function clearCache()
    {
        Artisan::call('optimize:clear');

        return back()->with('success', 'Cache cleared successfully!');
    }

//     public function logs()
// {
//     // Get the contents of the Laravel log file
//     $logPath = storage_path('logs/laravel.log');

//     $logs = File::exists($logPath) ? File::get($logPath) : 'No logs found.';

//     return view('settings.logs', compact('logs'));
// }

public function logs()
{
    $logPath = storage_path('logs/laravel.log');
    $logs = [];

    if (File::exists($logPath)) {
        $content = File::get($logPath);

        // This regex matches the start of a log entry
        $pattern = '/\[(.*?)\] (\w+)\.(\w+): (.*?)(?=\n\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\]|\z)/s';

        if (preg_match_all($pattern, $content, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $logs[] = [
                    'timestamp' => $match[1],
                    'env'       => $match[2],
                    'level'     => $match[3],
                    'message'   => trim($match[4]),
                ];
            }
        }
        $logs = array_reverse($logs); // Show newest first
    }

    return view('settings.logs', ['logs' => array_slice($logs, 0, 50)]);
}


}
