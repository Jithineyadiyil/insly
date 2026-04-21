<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use File;
use App\Http\Classes\Salesanalysis;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Jobs\SendEmailJob;

class SalesmonthlyanalysisCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'salesanalysisreport:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send sales analysis report to sales manager and board members to review the target';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {

        $now = Carbon::now();
        $now->setWeekStartsAt(0);
        $now->setWeekEndsAt(6);
        $weekEndDate = $now->endOfWeek()->format('Y-m-d');

        try {

            if ($weekEndDate == date('Y-m-d')) {
                $this->sendWeeklyReport();
                \Log::info("Sales target analysis report was send successfully!");
                $this->info('Sales target analysis report was send successfully!');
            }

            \Log::info("Sales target analysis report cron successfully run!");
            $this->info('Sales target analysis report cron successfully run!');
        } catch (Exception $e) {
            $this->info('Sales target analysis report cron failed!');
        }
    }
    
     private function sendWeeklyReport() {
      $now = Carbon::now();
        $now->setWeekStartsAt(0);
        $now->setWeekEndsAt(6);

        $monthStartDate = $now->startOfWeek()->format('Y-m-d H:i');
        $monthEndDate = $now->endOfWeek()->format('Y-m-d H:i');
        $salesPersonDetails = array();

        $salesAnalysis = new Salesanalysis();
        $salesAnalysis->startmonth = date('n', strtotime($monthStartDate));
        $salesAnalysis->endmonth = date('n', strtotime($monthEndDate));
        $salesAnalysis->year = date('Y');
        $salesAnalysis->adminFlag = true;
        $salesPersonDetails['weekdates'] = date('d.m.Y', strtotime($monthStartDate)) . " - " . date('d.m.Y', strtotime($monthEndDate));
        if ($salesAnalysis->startmonth > $salesAnalysis->endmonth) {
            $x = $salesAnalysis->startmonth;
            $salesAnalysis->startmonth = $salesAnalysis->endmonth;
            $salesAnalysis->endmonth = $x;
            $salesPersonDetails['weekdates'] = date('d.m.Y', strtotime($monthEndDate))  . " - " . date('d.m.Y', strtotime($monthStartDate));
        }
        $salesAnalysis->alltargetDetails = $salesAnalysis->targetDetails();

        $spreadsheet = $salesAnalysis->generateExcelgraph();

        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->setIncludeCharts(true);
        
        $filepath = storage_path() .'/app/downloads/salesanalysisreport';
        File::isDirectory($filepath) or File::makeDirectory($filepath, 0777, true, true);
     
        $filename = 'salesanalysisreport_' . time() . ".xlsx";

        $writer->save($filepath .'/' . $filename);

//        $weekStartDate = $now->startOfWeek()->format('Y-m-d H:i');
//        $weekEndDate = $now->endOfWeek()->format('Y-m-d H:i');
        $salesManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();

        //collect lead and quotation details
        if ($salesManager && count(get_object_vars($salesManager)) > 0) {
            $salesPersonDetails['name'] = $salesManager->name;
            
            $documentName = base_path() . '/storage/app/downloads/salesanalysisreport/' . $filename;

            $filedata = array();
            $filedata[0]['filename'] = $documentName;
            $filedata[0]['mime'] = File::mimeType($documentName);
            $filedata[0]['as'] = 'Salestargetanalysisreport.xlsx';
            
            $maildetails['to'] = $salesManager->email;
            $maildetails['name'] = $salesManager->name;
            
            $data['salepersonDetails'] = $salesPersonDetails;
            
            $maildetails['template'] = 'emails.salestargetanalysisreport';
            $maildetails['data'] = $data;
            $maildetails['replyto'] = 'diamondoperations@dbroker.com.sa';
            $maildetails['cc_data'] = ['b.alshaya@dbroker.com.sa'];
            $maildetails['attach'] = $filedata;
            $maildetails['subject'] = 'Weekly sales target analysis report ' . date('d.m.Y');

            $job = (new SendEmailJob($maildetails))
                    ->delay(Carbon::now()->addMinutes(1));

            dispatch($job);
            

        }
     }
}
