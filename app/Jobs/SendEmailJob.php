<?php

namespace App\Jobs;

use Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Artisan;

class SendEmailJob implements ShouldQueue {

    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;

    protected $maildetails;
    public $tries = 3;

    public function __construct($maildetails) {
        $this->maildetails = $maildetails;
    }

    public function handle() {
        $maildetails = $this->maildetails;
        $emailSendId = 0;
        $createdDate = date('Y-m-d H:i:s');

        try {
            // Recipient Mapping
            $emailMappings = [
                'operationperson@dbroker.com.sa' => env('OPERATION'),
                'technicalperson@dbroker.com.sa' => env('TECHNICAL'),
                'salesperson@dbroker.com.sa' => env('SALES'),
                'm.alrasheed@dbroker.com.sa' => 'm.alhumaidani@dbroker.com.sa',
                'm.hammam@dbroker.com.sa' => 'technicalofficer@dbroker.com.sa',
                'm.ezzat@dbroker.com.sa' => 'renewals@dbroker.com.sa',
                'm.alabdullatif@dbroker.com.sa' => env('MAIL_USERNAME'),
            ];

            if (!is_array($maildetails['to']) && isset($emailMappings[$maildetails['to']])) {
                $maildetails['to'] = $emailMappings[$maildetails['to']];
            }

            // Email details for logging
            $emailDetails = [
                'to_address' => is_array($maildetails['to'])   ? implode(',', $maildetails['to'])   : $maildetails['to'],
                'to_name' => $maildetails['name'] ?? '',
                'bcc_address' => '',
                'subject_text' => $maildetails['subject'],
                'data_text' => json_encode($maildetails['data'] ?? []),
                'content_text' => $maildetails['template'],
                'created_date' => $createdDate,
                'updated_date' => $createdDate,
                'created_by' => 8,
                'attachements' => !empty($maildetails['attach']) ? json_encode($maildetails['attach']) : null,
            ];

            if (!empty($maildetails['cc_data'])) {
                $emailDetails['cc_address'] = json_encode(array_unique(array_diff($maildetails['cc_data'], [$maildetails['to']])));
                $maildetails['cc_data'] = array_unique(array_diff($maildetails['cc_data'], [$maildetails['to']]));
            }

            $emailSendId = DB::table('email_table')->insertGetId($emailDetails);
//            Artisan::call('config:clear');
            $hosttype = (isset($maildetails['hosttype']) && $maildetails['hosttype'] === 'renewal') ? 'renewal' : 'info';
            \Log::info('Host type is:!' . $hosttype);
            // **Dynamically Set Mail Configuration**


            if (isset($maildetails['hosttype']) && $maildetails['hosttype'] === 'renewal') {
                // Create a new mail transport with renewal settings
                $transport = new \Swift_SmtpTransport(
                        env('MAIL_BACKUP_HOST', 'smtp.office365.com'),
                        env('MAIL_BACKUP_PORT', 587),
                        env('MAIL_BACKUP_ENCRYPTION', 'tls')
                );
                $transport->setUsername(env('MAIL_BACKUP_USERNAME'));
                $transport->setPassword(env('MAIL_BACKUP_PASSWORD'));

                // Create a new Swift_Mailer instance with this transport
                $swift = new \Swift_Mailer($transport);

                // Use this mailer for the current request
                Mail::setSwiftMailer($swift);

                // Set the "from" address for use in the message
                $fromAddress = env('MAIL_BACKUP_FROM_ADDRESS', 'renewal@dbroker.com.sa');
                $fromName = env('MAIL_BACKUP_FROM_NAME', 'Diamond Renewal');
            } else {
                // Default mail settings from your .env
                $transport = new \Swift_SmtpTransport(
                        env('MAIL_HOST', 'smtp.office365.com'),
                        env('MAIL_PORT', 587),
                        env('MAIL_ENCRYPTION', 'tls')
                );
                $transport->setUsername(env('MAIL_USERNAME'));
                $transport->setPassword(env('MAIL_PASSWORD'));

                // Create a new Swift_Mailer instance with this transport
                $swift = new \Swift_Mailer($transport);

                // Use this mailer for the current request
                Mail::setSwiftMailer($swift);

                // Set the "from" address for use in the message
                $fromAddress = env('MAIL_FROM_ADDRESS', 'info@dbroker.com.sa');
                $fromName = env('MAIL_FROM_NAME', 'Diamond Info');
            }


            \Log::error("From address: " . $fromAddress);
            \Log::error("From name: " . $fromName);

            if (env('APP_ENV') == 'local') {
               $data = array('error'=>null);
                Mail::send($maildetails['template'], $maildetails['data'] ?? [], function ($message) use ($maildetails, $fromAddress, $fromName) {
                $message->getHeaders()->addTextHeader('charset', 'utf-8');
                    $message->to(env('ERROR_SEND_EMAIL'), env('ERROR_SENDER_NAME'))->subject($maildetails['subject']);
                    $message->from($fromAddress, $fromName);
                    if (!empty($maildetails['attach'])) {
                        foreach ($maildetails['attach'] as $attachfile) {
                            $message->attach($attachfile['filename'], [
                                'as' => $attachfile['as'],
                                'mime' => $attachfile['mime'],
                            ]);
                        }
                    }
                });
            } else {

                // **Send Email**
                Mail::send($maildetails['template'], $maildetails['data'] ?? [], function ($message) use ($maildetails, $fromAddress, $fromName, $emailMappings) {
                    $message->to($maildetails['to'], $maildetails['name'] ?? '')->subject($maildetails['subject']);
                    $message->getHeaders()->addTextHeader('charset', 'utf-8');
                   // $message->getHeaders()->addTextHeader('Content-Type', 'text/html; charset=UTF-8');

                    // CC Emails
                    if (!empty($maildetails['cc_data'])) {
                        foreach ($maildetails['cc_data'] as $cc) {
                            if ($cc != null) {
                                 if (isset($emailMappings[$cc])) {
                                    $cc = $emailMappings[$cc];
                                }

                                $message->cc($cc);
                            }
                        }
                    }

                    // Attachments
                    if (!empty($maildetails['attach'])) {
                        foreach ($maildetails['attach'] as $attachfile) {
                            $message->attach($attachfile['filename'], [
                                'as' => $attachfile['as'],
                                'mime' => $attachfile['mime'],
                            ]);
                        }
                    }

                    // From Email Based on `hosttype`

                    $message->from($fromAddress, $fromName);
                    // Reply-To
                    if (!empty($maildetails['replyto'])) {
                        $message->replyTo($maildetails['replyto'], 'Diamond Insurance Broker');
                    }
                });
            }

//            Artisan::call('config:clear');
            // **Handle Email Failure**
            if (count(Mail::failures()) > 0) {
                DB::table('email_table')->where('id', $emailSendId)->update([
                    'error_text' => json_encode(Mail::failures()),
                ]);
            } else {
                DB::table('email_table')->where('id', $emailSendId)->delete();
            }
        } catch (\Exception $ex) {
            // **Error Handling & Logging**
            $data = ['error' => $ex->getMessage()];
            Artisan::call('config:clear');
             $error = $ex->getMessage();
            Mail::send("emails.emailqueueerrornotification", $data, function ($message) {
                $message->to(env('ERROR_SEND_EMAIL'), env('ERROR_SENDER_NAME'))->subject('Email queue error detected');
                $message->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
            });

            DB::table('email_table')->where('id', $emailSendId)->update([
                'error_text' => json_encode($ex->getMessage())." Line:".$ex->getLine(),
                'status' => 1,
            ]);

            \Log::error("Email Job Failed: " . $ex->getMessage()." Line:".$ex->getLine());
        }
    }
}
