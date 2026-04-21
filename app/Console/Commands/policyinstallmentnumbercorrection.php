<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class policyinstallmentnumbercorrection extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'policy:installmentnumbercorrection';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Policy installment number correction according to the due date order';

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
        $policies = DB::table('policies')->where('policy_status', '=', 2)->pluck('id');

        foreach ($policies as $policyId) {
            $installments = DB::table('policy_intallment')
                    ->where('policy_id', $policyId)
                    ->where('installment_type', '=', 1)
                    ->orderBy('due_date')
                    ->get();

            $number = 1;

            foreach ($installments as $inst) {
                DB::table('policy_intallment')
                        ->where('id', $inst->id)
                        ->update(['installment_number' => $number]);

                $number++;
            }
        }
    }
}
