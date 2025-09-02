<?php

namespace App\Http\Controllers;

use App\Models\Deadline;
use App\Models\AcademicLevels;
use App\Models\Countries;
use App\Models\Fare;
use App\Models\Order;
use App\Models\User;
use App\Models\Invoice;
use App\Models\File;
use App\Mail\OrderAdminMail;
use App\Mail\OrderUserMail;
use App\Http\Requests\StoreOrderRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;


class OrderController extends Controller
{
    //
    public function index (){
        $deadline = Deadline::all();
        $academic_levels = AcademicLevels::all();
        $countries = Countries::all();
        $fares = Fare::all();

        return view('order', compact('deadline', 'academic_levels', 'countries', 'fares'));
    }

    public function store(StoreOrderRequest $request){

        // dd($request->all());
        // Get the reCAPTCHA response from the request
        $recaptcha = $request->input('g-recaptcha-response');
    
        // Check if the reCAPTCHA response is null
        if (is_null($recaptcha)) {
            return redirect()->back()->with('error', 'Please complete the reCAPTCHA to proceed.');
        }
    
        // Verify the reCAPTCHA response with Google's API
        $url = "https://www.google.com/recaptcha/api/siteverify";
        $params = [
            'secret' => config('services.recaptcha.secret'),
            'response' => $recaptcha,
            'remoteip' => $request->ip()
        ];
        
        $client = new \GuzzleHttp\Client();
        $response = $client->post($url, ['form_params' => $params]);
        $responseBody = json_decode($response->getBody(), true);
    
        // Check if the reCAPTCHA verification was successful
        if (!$responseBody['success']) {
            return redirect()->back()->with('error', 'reCAPTCHA verification failed. Please try again.');
        }
        $fare = Fare::where(['academic_level_id' => $request->academic_level_id, 'deadline_id' => $request->deadline_id])->firstOrFail();
        // dd($fare);
        $request->merge([
            "price_per_page"    => $fare->per_page_price,
            "price_per_slide"   => $fare->per_slide_price,
            "price_per_poster"  => $fare->per_poster_price,
            "total_price"       => ($fare->per_page_price * $request->no_of_pages)+($fare->per_slide_price * $request->ppt_slide)+($fare->per_poster_price * $request->poster),
        ]);

        $user = User::where('email', $request->email)->first();
        $password = Str::random(8);
        $flag = false;

        if(!$user){
            $flag = true;
            $user = User::create(
                [
                    'name' => $request->name,
                    'email'=> $request->email,
                    'password'=> Hash::make($password),
                    'email_verified_at'=>now(),
                ]
            );
            // dd($user->roles());
            $user->roles()->sync(2);
            session()->flash('userData', ['userEmail' => 'Customer Account' . ' ' . $user->email . ' ' . 'created successfully check your email for login credentials', 'userId' => $user->id]);
        }
        $request->merge(['user_id' => $user->id]);
        $order = Order::create($request->all());
        
        // return $order;
        $invoice = Invoice::create([
            "ref_no"    => Str::uuid()->toString(),
            "amount"    => $order->total_price,
            "order_id"  => $order->id,
            "user_id"   => $user->id,
            "gateway"   => "stripe",
            "currency"  => "AED",
        ]);
        
        $files = [];
        
        if ($request->hasfile('files')) {
            foreach($request->file('files') as $file)
            {
                $fileName = uniqid().'_'.time().'_'.$file->getClientOriginalName();
                $filePath = $file->storeAs( 'uploads' , $fileName, 'public');
                array_push( $files, $filePath);
                File::create([
                    "order_id" => $order->id,
                    "file_path" => $filePath
                ]);
            }
        }
        $data=['password' => $password , 'flag' => $flag, 'invoice' => $invoice];
        
        // Send mail to user
        Mail::to($request->email)->send(new OrderUserMail($order, $files, $data));
        
        // Send mail to admin
        Mail::to("info@thesiswritingservices.ae")->send(new OrderAdminMail($order, $files));

        // return redirect()->route('order');
        return redirect()->route('invoice', ['reference' => $invoice->ref_no]);
    }

    public function invoice(Request $request)
    {
        if ($request->query('reference')) {
            $invoice = Invoice::where(['ref_no' => $request->query('reference'), 'status_id' => 4 ])->firstOrFail();
            $order = Order::where(['id' => $invoice->order_id])->firstorFail();
            return view('invoice', compact('invoice','order'));
        }
        return redirect()->route('order');
    }
}
