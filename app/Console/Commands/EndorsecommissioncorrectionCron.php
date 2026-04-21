<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use File;
use Illuminate\Support\Facades\Date;
use Elibyy\TCPDF\Facades\TCPDF;

class EndorsecommissioncorrectionCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Commission:DeleteendorsementCorrection';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Correct the Commission of endorsements that has under category delete or downgrade';
    public $notificationFile = null;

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
        DB::beginTransaction();
        try {

            $commissionDetails = DB::table('policy_endorsement as pe')
                            ->join('policy_intallment as ins', function ($ejoin) {
                                $ejoin->on('ins.endorsement_id', '=', 'pe.id');
                                $ejoin->whereIn('pe.endorsement_type', [3, 4]);
                            })->join('policy_commission as pc', 'pc.installment_id', '=', 'ins.id')
                            ->select('pc.id', 'pc.amount', DB::raw('(select count(id) from policy_commission  where installment_id=ins.id) as ccount'))->whereIn('pe.endorsement_type', [3, 4])->having('ccount', '>=', 1)->orderBy('pc.policy_id')->get();

            foreach ($commissionDetails as $commission) {

                if ($commission->amount > 0) {
                    $newamount = -1 * $commission->amount;

                    DB::table('policy_commission')->where('id', $commission->id)->update(array('amount' => $newamount));
                }
            }


            DB::commit();
        } catch (Exception $e) {
            \Log::info("Endorsement commission updates cron failed!");
            $this->info('Endorsement commission updates cron failed!');
            DB::rollBack();
        }
    }

}
