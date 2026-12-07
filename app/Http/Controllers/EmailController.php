<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use Illuminate\Mail\Mailable;

class EmailController extends Controller
{
    

    public function getlead(Request $request){

        $data["title"] = "The Publishing Geeks Lead";
        
        foreach(['ahmed9887246@gmail.com'] as $emails)
        Mail::send('emails.leadform', [], function($message)use($emails,$data) {
            $message->to($emails)->subject($data["title"]);
        });
        
        return redirect()->back()->withSuccess('Your Form Has Been Submitted Successfully.');


    }
}
