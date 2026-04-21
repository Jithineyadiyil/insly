<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AssignedbyCorrectionCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'policy:assignedbycorrection';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assyned by value updated to old policies';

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

            $this->assignedbysetting();
            DB::commit();
            $this->info('Assigned by value setting cron');
        } catch (Exception $e) {

            DB::rollBack();
        }
    }

    private function assignedbysetting() {

        $policyDetails = DB::table('policies as p')
                        ->select('p.id', 'p.assigned_by', DB::raw("(Select group_concat(salesperson_id) from policy_salesperson  where policy_id=p.id) as salesPerson"))->orderByDesc('p.id')->get();
        $updatedate = date('Y-m-d H:i:s');
        foreach ($policyDetails as $policies) {

            if ($policies->salesPerson != null && $policies->assigned_by == null) {
                $salepersonarray = explode(',', $policies->salesPerson);
                if (count($salepersonarray) > 0) {
                    DB::table('policies')->where('id', '=', $policies->id)->update(array('assigned_by' => $salepersonarray[0], 'updated_at' => $updatedate));
                    \Log::info('updated policy-' . $policies->id);
                    $this->info('updated policy-' . $policies->id);
                }
            }
        }
    }
}
