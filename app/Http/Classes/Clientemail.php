<?php

namespace App\Http\Classes;

use App\Jobs\SendEmailJob;
use Carbon\Carbon;

/**
 * Description of Dashboard
 *
 * @author j.mani
 */
class Clientemail {

    public static function clientnotifications($type, $maildetails) {

        switch ($type) {

            case "newendorsement":
                $template = 'emails.Client.endorsementcreation';
                Clientemail::send_email($maildetails, $template);
                break;
            case "statusupdate":
                $template = 'emails.Client.endorsementstatuschange';
                Clientemail::send_email($maildetails, $template);
                break;

            case "commentadd":
                $template = 'emails.Client.endorsementcommentadd';
                Clientemail::send_email($maildetails, $template);
                break;
            case "pendingwithclientescalation":
                $template = 'emails.Client.pendingwithclientescalation';
                Clientemail::send_email($maildetails, $template);
                break;
            case "completed":
                $template = 'emails.Client.endorsementcrmclose';
                Clientemail::send_email($maildetails, $template);
                break;
            case "invoicenotification":
                $template = 'emails.Client.installmentduenotification';
                Clientemail::send_email($maildetails, $template);
                break;
            case "newcomplaint":
                $template = 'emails.Client.newcomplaint';
                Clientemail::send_email($maildetails, $template);
                break;
             case "complaintstatuschange":
                $template = 'emails.Client.complaintstatuschange';
                Clientemail::send_email($maildetails, $template);
                break;
            
            case "complaintclose":
                $template = 'emails.Client.complaintclose';
                Clientemail::send_email($maildetails, $template);
                break;
            case "complaintcomment":
                $template = 'emails.Client.complaintcomments';
                Clientemail::send_email($maildetails, $template);
                break;
            case "complaintpendingwithclient":
                $template = 'emails.Client.complaintpendingwithclient';
                Clientemail::send_email($maildetails, $template);
                break;
            case "endorsementsla":
                $template = 'emails.Client.endorsementrequestsla';
                Clientemail::send_email($maildetails, $template);
                break;
            case "claimcomment":
                $template = 'emails.Client.claimcommentadd';
                Clientemail::send_email($maildetails, $template);
                break;
            case "newclaim":
                $template = 'emails.Client.newclaim';
                Clientemail::send_email($maildetails, $template);
                break;
            
            case "claim_pendingwithclient":
                $template = 'emails.Client.claimpendingwithclient';
                Clientemail::send_email($maildetails, $template);
                break;
            
            case "claimclosed":
                $template = 'emails.Client.claimclose';
                Clientemail::send_email($maildetails, $template);
                break;
            
            
            
            case "other":
                $template = '';
                Clientemail::send_email($maildetails, $template);
                break;
        }
    }

    /** Function to handle for send a message
     * To send email
     * @param string $to
     * @param string $data
     */
    public static function send_email($maildetails, $template = null) {
        //New quote request is raised


        $maildetails['template'] = $template;

        $job = (new SendEmailJob($maildetails))
                ->delay(Carbon::now()->addMinutes(1));

        dispatch($job);
    }
}
