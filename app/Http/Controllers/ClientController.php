<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientInviteRequest;
use App\Mail\ClientInvitationMail;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

use function Symfony\Component\Clock\now;

class ClientController extends Controller
{
    public function index(){
        if(!auth('web')->user()->is_super_admin){
            abort(403);
        }

        try {
            $clients = Client::withCount(['users', 'shortUrls', 'shortUrlHits'])->orderBy('id','desc')->paginate(10)
            ->through(function($client){
                return (object) [
                    'name' => ucfirst($client->name),
                    'email' => $client->email,
                    'users_count' => $client->users_count,
                    'total_urls_count' => $client->short_urls_count,
                    'total_hits_count' => $client->short_url_hits_count,
                ];
            });
            
            return view('clients.index', compact('clients'));

        } catch (\Throwable $th) {
            abort(500, $th->getMessage());
        }
        
    }

    public function store(ClientInviteRequest $request){
        if(!auth('web')->user()->is_super_admin){
            return response()->json(["success" => false, "message" => trans('cruds.global.error_message')], 400);
        }
        DB::beginTransaction();
        try{
            $password = Str::password(8);

            $client = Client::create([
                'name' => $request->name,
                'email' => $request->email
            ]);

            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($password),
                'role' => 'admin',
                'client_id' => $client->id,
                'email_verified_at' => now()
            ]);

            // Send invitation email
            Mail::to($client->email)->send(new ClientInvitationMail($client->name, $client->email, $password));

            DB::commit();

            session()->flash('success', __('cruds.client.messages.stored'));

            return response()->json([
                "success" => true,
                "message" => trans('cruds.client.messages.stored')
            ]);
        } catch(\Throwable $th){
            DB::rollBack();
            return response()->json(["success" => false, "message" => trans('cruds.global.error_message')], 400);
        }
    }
}