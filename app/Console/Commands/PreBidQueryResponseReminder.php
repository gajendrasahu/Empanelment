<?php

namespace App\Console\Commands;
use Illuminate\Support\Facades\Log;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\PreBidResponseReminderEmail;

class PreBidQueryResponseReminder extends Command
{
    protected $signature = 'prebidresponse:reminder';

    protected $description = 'Send pre-bid response reminder';


    public function handle()
    {
        $today 		= 	Carbon::today();
		
		Log::info('Sending pre-bid response reminder');
		
		$records	=	DB::table('eoi_request_prebid_forwarded as f')
						->join('eoi_request as r', 'r.requestid', '=', 'f.requestid')
						->join('department_tbl as dept', 'dept.userid', '=', 'r.userid')
						->where('f.postedby', 'CHiPS')
						->whereNotNull('dept.officialemail')
						->whereRaw('DATE(r.prebidlastdate) < NOW()')
						->whereRaw('DATE(r.deadlinedate) > NOW()')
						->whereIn(
							DB::raw('DATEDIFF(r.deadlinedate, CURDATE())'),
							[14,12,10,8,6,4,2,1]
						)
						->whereNotExists(function ($query) {
							$query->select(DB::raw(1))
								->from('eoi_request_prebid_forwarded as d')
								->whereColumn('d.requestid','f.requestid')
								->where('d.postedby', 'DEPARTMENT');
						})
						->select(
							'r.requestid',
							'r.engagementname',
							'r.eoinumber',
							'r.deadlinedate',
							'r.prebidlastdate',
							'dept.officialemail'
						)
						->get();

        foreach ($records as $eoi)
        {
			/*
            Mail::to($eoi->officialemail)
			->cc([
				'ceo@cgchips.in',
				'jceop@cgchips.in',
				'jceo.finance@cgchips.in',
				'singh.ranjeet@cgchips.in',
				'divya_tiwari@cgchips.in',
				'empl.chips@cgchips.in',
			])
			->send(new PreBidResponseReminderEmail($eoi));
			*/
        }
        return Command::SUCCESS;
    }
}
?>