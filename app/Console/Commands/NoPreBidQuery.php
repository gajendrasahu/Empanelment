<?php

namespace App\Console\Commands;
use Illuminate\Support\Facades\Log;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\WorkOrderExpiryEmail;
use App\Mail\ForwardPreBidQueryEmail;
use App\Mail\NoPreBidQueryEmail;

class NoPreBidQuery extends Command
{
    protected $signature = 'noprebid:prebid-not-received';

    protected $description = 'Notify the concerned Department or Project Manager when no pre-bid queries are received from vendors.';

    public function handle()
    {
        $today		=	Carbon::today();

		$noPreBid	=	DB::table('eoi_request as a')
						->join('department_tbl as b','b.userid','=','a.userid')
						->whereNotNull('a.prebidlastdate')
						->whereNotNull('a.deadlinedate')
						->where('a.iscancelled',0)
						->where('a.noPreBidReminder',0)
						->where('a.isClosed',0)						
						->where('a.prebidlastdate','<',now())
						->where('a.deadlinedate','>=',now())						
						->whereNotExists(function ($query) {
							$query->select(DB::raw(1))
								->from('eoi_request_prebid as b')
								->whereColumn('b.requestid','a.requestid')
								->whereNotNull('b.forwardedon');
						})
						->select('a.requestid','a.eoinumber','a.engagementname','a.releasedate','a.prebidlastdate','a.deadlinedate','a.interviewdate','b.officialemail')
						->get();
		
		
		foreach($noPreBid as $eoi)
		{
			if($eoi->officialemail)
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
				->send(new NoPreBidQueryEmail($eoi));				
				
				*/
				
				Mail::to($eoi->officialemail)
				->cc([
					'chinmaysahu0116@gmail.com',
				])
				->send(new NoPreBidQueryEmail($eoi));				
			}
			
			DB::table('eoi_request')
			->where('requestid',$eoi->requestid)
			->update([
				'noPreBidReminder'	=>	1
			]);
		}        		
			
		return Command::SUCCESS;
    }
}
?>