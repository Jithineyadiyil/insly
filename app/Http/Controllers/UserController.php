<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use \View as View;
use Illuminate\Support\Facades\DB;
use Mail;
use App\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use GuzzleHttp\Client;
use App\Jobs\SendEmailJob;

class UserController extends Controller {
    /*
      |--------------------------------------------------------------------------
      | Register Controller
      |--------------------------------------------------------------------------
      |
      | This controller handles the registration of new users as well as their
      | validation and creation. By default this controller uses a trait to
      | provide this functionality without requiring any additional code.
      |
     */

    protected $layout = 'layouts.new';

    public function __construct() {
        
    }

    public function index() {
        //return view('pdfcheckhtml'); 
        // check the user is loggined or not 

        if (isset(Auth::user()->user_type) && Auth::user()->user_type == 'customer' && Auth::user()->status == 1) {
            return redirect()->route('customerdashboard');
        } else if (isset(Auth::user()->name) && Auth::user()->status == 1) {
            //go to the dashboard of the portal
            return redirect('/dashboard');
        } else {
            return view('login');
        }
    }

    public function show() {

        //return view('newhome')->with('name', 'Victoria');
        return View::make('newhome', ['name' => 'Victoria']);
    }

    public function checklogin(Request $request) {


        //server side validation
        $this->validate($request, [
            'email' => 'required|email',
            'password' => [
                'required',
                'string',
                'min:8',
            ]
        ]);

        // set the user tabel setting
        $user_data = array(
            'email' => $request->get('email'),
            'password' => $request->get('password'));

        if (Auth::attempt($user_data)) {

            //set user roles
            //return redirect()->route('listcustomerdata'); 
            //User's login log entry
            $user = Auth::user();

            if (in_array($user->id, [4, 6, 8, 9, 10, 78, 79]) && $user->status == 1) {
                return $this->dashboardredirect($user);
            }

            if ($user->status == 1) {
                $otp = rand(100000, 999999);

                // Save OTP with expiry (10 minutes)
                $user->otp = $otp;
                $user->otp_expires_at = Carbon::now()->addMinutes(3);
                $user->save();

                // Logout user until OTP verified
                Auth::logout();
                session(['otp_user_id' => $user->id]);

                $this->loginotpSend($user, $otp);
                if ($user->mobile != null) {
                    $this->sendloginOtpSms($user->mobile, $otp);
                }


                // Redirect to OTP page
                return redirect()->route('otp.form')->with('email', $user->email);
            } else {
                return back()->with('error', 'Not a valid user');
            }
        } else {
            return back()->with('error', 'wrong login details');
        }
    }

    public function successlogin() {
        return redirect()->route('dashboard');
        //return view('success');
    }

    public function register() {
        
    }

    /**
     * 
     * @return type
     */
    public function logout(Request $request) {
        Auth::logout();

        // 🔥 THIS IS THE MISSING PART
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function forgotpassword(Request $request) {
        $validator = $this->validate($request, [
            'user_email' => 'required|email',
        ]);

        $user = User::where('email', $request->get('user_email'))->where('status', "=", '1')->whereIn('user_type', [1, 3])->first();
        if ($user && count(get_object_vars($user)) > 0) {
            //send new password to the user email 
            $otp = rand(100000, 999999);

            // Save OTP with expiry (3 minutes)
            $user->reset_otp = $otp;
            $user->reset_otp_expires_at = Carbon::now()->addMinutes(3);
            $user->save();
            $this->changepasswordotpSend($user, $otp);
            if ($user->mobile != null) {
                $this->sendloginOtpSms($user->mobile, $otp, 'forgotpassword');
            }
            session(['reset_user_id' => $user->id]);

            return redirect()->route('forgot.otp.form')
                            ->with('success', 'OTP sent to your email');
        } else {
            return redirect()->route('login')->with('error', 'No user exists for the given email ID.');
        }
    }

    /**
     * Verify OTP area
     * @param Request $request
     * @return type
     */
    public function verifyOtp(Request $request) {
        $this->validate($request, [
            'otp' => 'required'
        ]);

        try {
            $user = User::find(session('otp_user_id'));

            if (!$user) {
                return redirect()->route('login')->with('error', 'Session expired. Please login again.');
            }

            if (
                    $user->otp &&
                    $user->otp_expires_at &&
                    Carbon::now()->lte($user->otp_expires_at) &&
                    (int) $user->otp === (int) $request->otp
            ) {



                if ($user->status == 1) {
                    Auth::login($user);

                    // Clear OTP
                    $user->otp = null;
                    $user->otp_expires_at = null;
                    $user->save();
                    return $this->dashboardredirect($user);
                } else {

                    return back()->with('error', 'Not a valid user');
                }
            }

            return back()->with('error', 'Invalid or expired OTP');
        } catch (\Exception $ex) {

            \Log::error($ex);

            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /**
     * 
     * @return type
     */
    public function showOtpForm() {

        $user = User::find(session('otp_user_id'));

        if (!$user || !$user->otp_expires_at) {
            return redirect()->route('login')->with('error', 'Session expired');
        }

        return view('otpverify')->with([
                    'expires_at' => $user->otp_expires_at ? Carbon::parse($user->otp_expires_at)->timestamp : 0
        ]);
    }

    /**
     * Login Otp email sending area
     * @param type $user
     * @param type $otp
     */
    protected function loginotpSend($user, $otp) {
        try {
            // Send OTP (email example)
            $maildetails['to'] = $user->email;
            $maildetails['name'] = $user->name;
            $data['name'] = $user->name;
            $data['username'] = $user->email;
            $data['otp'] = $otp;
            $data['created_at'] = date('Y-m-d H:i:s');
            $maildetails['subject'] = "New Login OTP";
            $templatename = 'emails.userloginotp';
            //Otp for login send area
            Mail::send($templatename, $data, function ($message) use ($maildetails) {
                $message->to($maildetails['to'], $maildetails['name'])->subject
                        ($maildetails['subject']);
                $message->getHeaders()->addTextHeader('charset', 'utf-8');
                $message->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
            });
        } catch (\Exception $e) {
            \Log::error($e);
        }
    }

    /**
     * Resend functionality
     * @return type
     */
    public function resendOtp() {
        $user = User::find(session('otp_user_id'));

        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Session expired']);
        }

        // block resend before expiry
        if ($user->otp_expires_at && Carbon::now()->lt($user->otp_expires_at)) {

            $otp = $user->otp;
        } else {
            $otp = rand(100000, 999999);

            $user->otp = $otp;
            $user->otp_expires_at = Carbon::now()->addMinutes(3);
            $user->save();
        }
        // send email
        $this->otpSend($user, $otp);
        if ($user->mobile != null) {
            $this->sendloginOtpSms($user->mobile, $otp, 'login');
        }
        return response()->json([
                    'status' => 'success',
                    'expires_at' => $user->otp_expires_at->timestamp
        ]);
    }

    /**
     * SMS to send the registered mobile number
     * @param type $phone
     * @param type $otp
     * @param type $type
     * @return bool
     */
    private function sendloginOtpSms($phone, $otp, $type = 'login') {
        try {
            $client = new Client();

            if ($type == 'forgotpassword') {

                $bodytext = "Diamond system password reset verification code is $otp. Please do not share this code, sharing this code with others may expose you to fraud.";
            } else {
                $bodytext = "Diamond system account verification code is $otp. Please do not share this code, sharing this code with others may expose you to fraud .";
            }


            $response = $client->post('https://el.cloud.unifonic.com/rest/SMS/messages', [
                'body' => http_build_query([
                    'AppSid' => env('UNIFONIC_APP_SID'),
                    'SenderID' => env('UNIFONIC_SENDER'),
                    'Body' => $bodytext,
                    'Recipient' => $phone,
                ]),
                'headers' => [
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'Accept' => 'application/json'
                ]
            ]);

            $result = json_decode($response->getBody(), true);

            \Log::info('SMS Response', $result);

            return $result;
        } catch (\Exception $e) {
            \Log::error('SMS Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Dashboard redirect conditions 
     * @param type $user
     * @return type
     */
    private function dashboardredirect($user) {
        DB::table('user_log')->insert([
            'login_user_id' => $user->id,
            'login_date' => date('Y-m-d H:i')
        ]);

        if ($user->user_type == 'customer') {
            return redirect()->route('customerdashboard');
        } elseif (in_array('ROLE_MANAGEMENT_ADMIN', $user->roles)) {
            return redirect()->route('managementpolicy');
        } else {
            return redirect()->route('dashboard');
        }
    }

    /**
     * Otp email sending area
     * @param type $user
     * @param type $otp
     */
    protected function changepasswordotpSend($user, $otp) {
        try {
            // Send OTP (email example)
            $maildetails['to'] = $user->email;
            $maildetails['name'] = $user->name;
            $data['name'] = $user->name;
            $data['username'] = $user->email;
            $data['otp'] = $otp;
            $data['created_at'] = date('Y-m-d H:i:s');
            $maildetails['subject'] = "Change password OTP";
            $templatename = 'emails.userchangepasswordotp';
            //Otp for login send area
            Mail::send($templatename, $data, function ($message) use ($maildetails) {
                $message->to($maildetails['to'], $maildetails['name'])->subject
                        ($maildetails['subject']);
                $message->getHeaders()->addTextHeader('charset', 'utf-8');
                $message->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
            });
        } catch (\Exception $e) {
            \Log::error($e);
        }
    }

    /**
     * Forgot password process related otp entring form
     * @return type
     */
    public function showforgotpasswordOtpForm() {
        $user = User::find(session('reset_user_id'));

        if (!$user || !$user->reset_otp_expires_at) {
            return redirect()->route('login')->with('error', 'Session expired');
        }

        return view('forgotpasswordotpverify')->with([
                    'expires_at' => $user->reset_otp_expires_at ? Carbon::parse($user->reset_otp_expires_at)->timestamp : 0
        ]);
    }

    /**
     * Verify the otp which generated at the time of forgot password process
     * @param Request $request
     * @return type
     */
    public function verifyforgotpasswordOtp(Request $request) {
        $this->validate($request, [
            'otp' => 'required'
        ]);

        $user = User::find(session('reset_user_id'));

        if (!$user) {
            return redirect()->route('forgot.form')->with('error', 'Session expired');
        }

        if ((int) $user->reset_otp !== (int) $request->otp) {
            return back()->with('error', 'Invalid OTP');
        }

        if (Carbon::now()->gt($user->reset_otp_expires_at)) {
            return back()->with('error', 'OTP expired');
        }

        session(['otp_verified' => true]);

        return redirect()->route('forgot.reset.form');
    }

    /**
     * 
     */
    public function showResetForm() {
        return view('forgotpassword');
    }

    /**
     * reset password area
     * @param Request $request
     * @return type
     */
    public function resetPassword(Request $request) {


        $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/',
            ],
            'password_confirmation' => 'required|same:password',
                ], [
            'password.regex' => 'The password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
            'password.min' => 'The password must be at least 8 characters long.',
            'password.confirmed' => 'The new password and confirmation password must match.',
        ]);

        if (!session('otp_verified')) {
            return redirect()->route('forgot.form');
        }

        $user = User::find(session('reset_user_id'));
        $user->password = Hash::make($request->password);
        $user->reset_otp = null;
        $user->reset_otp_expires_at = null;
        $user->save();

        // Clear session
        session()->forget(['reset_user_id', 'otp_verified']);

        return redirect()->route('login')->with('success', 'Password reset successful');
    }

    /**
     * Function to deactivate customer user account
     * @param type $id
     * @return type
     */
    public function deactivate($id) {
        try {
            DB::table('users')
                    ->where('id', $id)
                    ->update(['status' => '0']); // ENUM value
            //send deactivation email to user
            $template = 'emails.Client.userdeactivate_operation';
            $userdetail = DB::table('users')->select('*')->where('id', $id)->first();
            $maildetails['to'] = $userdetail->email;
            //$maildetails['to'] = 'j.mani@dbroker.com.sa';
            $maildetails['name'] = $userdetail->name;

            $maildetails['subject'] = "Important: Account Deactivation Notice " . $userdetail->name;
            $maildetails['hosttype'] = 'other'; //For identify the sender email
            $maildetails['template'] = $template;
            $data['name'] = $userdetail->name;
            $maildetails['data'] = $data;
            $maildetails['replyto'] = 'diamondoperations@dbroker.com.sa';

            $job = (new SendEmailJob($maildetails))
                    ->delay(Carbon::now()->addMinutes(1));

            dispatch($job);

            return response()->json([
                        'success' => true,
                        'message' => 'User deactivated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                        'success' => false,
                        'message' => 'Something went wrong'
                            ], 500);
        }
    }

    /**
     * Function to activate customer user account
     * @param type $id
     * @return type
     */
    public function activate($id) {
        try {
            DB::table('users')
                    ->where('id', $id)
                    ->update(['status' => '1']); // ENUM value


            $template = 'emails.Client.useractivate_operation';
            $user = User::find($id);
            $password = $user->generateRandomPassword(8);
            $user->password = Hash::make($password);
            $user->save();

            $maildetails['to'] = $user->email;
            //$maildetails['to'] = 'j.mani@dbroker.com.sa';
            $maildetails['name'] = $user->name;

            $maildetails['subject'] = "Important: Account activation Notice " . $user->name;

            $maildetails['hosttype'] = 'other'; //For identify the sender email
            $maildetails['template'] = $template;
            $data['name'] = $user->name;
            $data['email'] = $user->email;
            $data['password'] = $password;
            $maildetails['data'] = $data;
            $maildetails['replyto'] = 'diamondoperations@dbroker.com.sa';

            $job = (new SendEmailJob($maildetails))
                    ->delay(Carbon::now()->addMinutes(1));

            dispatch($job);

            return response()->json([
                        'success' => true,
                        'message' => 'User activated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                        'success' => false,
                        'message' => 'Something went wrong'
                            ], 500);
        }
    }
}
