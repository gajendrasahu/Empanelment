<?php

namespace App\Console\Commands;
use Illuminate\Support\Facades\Log;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\WorkOrderExpiryEmail;

use App\Mail\ForwardPreBidQueryEmail;

class ForwardPreBidQuery extends Command
{
    protected $signature = 'forwardprebid:forward-prebid-query';

    protected $description = 'Forward the pre-bid query to the concerned Department or Project Manager.';

    public function handle()
    {
        $today		=	Carbon::today();

		$preBids	=	DB::table('eoi_request_prebid as a')
						->join('eoi_request as b', 'b.requestid', '=', 'a.requestid')
						->join('department_tbl as c', 'c.userid', '=', 'b.userid')
						->whereNotNull('b.prebidlastdate')
						->whereNotNull('c.officialemail')
						->whereNotNull('a.forwardedon')
						->whereRaw('b.prebidlastdate < NOW()')
						->whereRaw('b.deadlinedate > NOW()')
						->where('b.iscancelled', 0)
						->where('b.isClosed', 0)
						->where('a.prebidstatus', 'PENDING')
						->select(
							'b.requestid',
							'b.userid',
							'c.departmentname',
							'c.officialemail',
							'b.projecttitle',
							'b.eoinumber',
							'b.engagementname',
							'b.releasedate',
							'b.prebidlastdate',
							'b.deadlinedate',
							'b.interviewdate',
							DB::raw('GROUP_CONCAT(DISTINCT a.vendorid) as vendorids')
						)
						->groupBy(
							'b.requestid',
							'b.userid',
							'c.departmentname',
							'c.officialemail',
							'b.projecttitle',
							'b.eoinumber',
							'b.engagementname',
							'b.releasedate',
							'b.prebidlastdate',
							'b.deadlinedate',
							'b.interviewdate'
						)
						->get();		
			
			

			foreach($preBids as $eoi)
			{
				$vids	=	explode(',',$eoi->vendorids);
				$vendors=	DB::table('vendor_tbl')->select('companyname')->whereIn('vendorid',$vids)->get();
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
				->send(new ForwardPreBidQueryEmail($eoi));				
				
				*/
				Mail::to($eoi->officialemail)
				->cc([
					'chinmaysahu0116@gmail.com',
				])
				->send(new ForwardPreBidQueryEmail($eoi,$vendors));				

				DB::table('eoi_request_prebid_forwarded')
				->insert([
					'requestid'		=>	$eoi->requestid,
					'fromuserid'	=>	1,
					'touserid'		=>	$eoi->userid,
					'creationdate'	=>	now(),				
					'message'		=>	NULL,
					'attachment'	=>	NULL,
					'postedby'		=>	'CHiPS',
					'isprebid'		=>	1
				]);

				
				DB::table('eoi_request_prebid')
				->where('requestid',$eoi->requestid)
				->where('isprebid',1)
				->update([
					'prebidstatus'	=>	'FORWARDED',
				]);

			}        		
			
			return Command::SUCCESS;
    }
}
?>