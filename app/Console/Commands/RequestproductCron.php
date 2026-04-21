<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Excel;
use File;
use App\Http\Classes\RequestFiltter;

class RequestproductCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Request:productupdate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update the new product field with old value';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle() {
        $preferdCompaniesDetails = DB::table('crm_main_table as r')->leftJoin('line_of_business as b', 'b.id', '=', 'r.crm_line_of_business')->select('r.id', 'b.title', 'b.id as lobid')->whereNotNull('r.crm_line_of_business')->get();
        $differentArr = [7 => 22, 19 => 18, 35 => 43];
        foreach ($preferdCompaniesDetails as $lob) {
            $productId = DB::table('insurance_product')->select('id', 'category')->where('product_name', 'like', '%' . $lob->title . '%')->first();

            if ($productId) {
                DB::table('crm_main_table')->where('id', $lob->id)->update(array('crm_product' => $productId->id, 'dummy_lob' => $lob->lobid ,'crm_line_of_business'=>$productId->category));
                file_put_contents(storage_path() . "/productupdate.txt", $productId->id . "#Title:" . $lob->title . "##Category:" . $productId->category . "\n/n", FILE_APPEND);
            } else if (in_array($lob->lobid, $differentArr)) {
                $key = array_search($lob->lobid, $differentArr);
                DB::table('crm_main_table')->where('id', $lob->id)->update(array('crm_product' => $key, 'dummy_lob' => 1,'crm_line_of_business'=>$lob->lobid));
                file_put_contents(storage_path() . "/productupdate.txt", $key . "#Title:" . $lob->title . "\n/n", FILE_APPEND);
            }
        }
    }

}
