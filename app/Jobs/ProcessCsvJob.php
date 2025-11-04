<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessCsvJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $upload = $this->upload;
        $upload->update(['status' => 'processing']);
    
        try {
            $csv = Reader::createFromPath(storage_path('app/' . $upload->filename), 'r');
            $csv->setHeaderOffset(0);
            
            foreach ($csv as $record) {
                // Clean non-UTF8
                $record = array_map(fn($v) => mb_convert_encoding($v, 'UTF-8', 'UTF-8'), $record);
                
                // UPSERT using unique_key
                Product::updateOrCreate(
                    ['unique_key' => $record['UNIQUE_KEY']],
                    [
                        'product_title' => $record['PRODUCT_TITLE'],
                        'product_description' => $record['PRODUCT_DESCRIPTION'],
                        'style' => $record['STYLE#'],
                        'sanmar_mainframe_color' => $record['SANMAR_MAINFRAME_COLOR'],
                        'size' => $record['SIZE'],
                        'color_name' => $record['COLOR_NAME'],
                        'piece_price' => $record['PIECE_PRICE'],
                    ]
                );
            }
    
            $upload->update(['status' => 'completed']);
        } catch (\Exception $e) {
            $upload->update(['status' => 'failed']);
        }
    }
}
