<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\MemberInviteRequest;
use App\Mail\MemberInvitationMail;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

use function Symfony\Component\Clock\now;

class MemberController extends Controller
{

    private $authUser;

    public function __construct()
    {
        $this->authUser = auth('web')->user();
    }

    public function index(){
        if(!auth('web')->user()->is_admin){
            abort(403);
        }
        try {
            $members = User::withCOunt(['shortUrls', 'shortUrlHits'])->where('client_id', $this->authUser->client_id)->where('created_by', $this->authUser->id)->orderBy('id','desc')->paginate(10)
            ->through(function($member){
                return (object) [
                    'name' => ucfirst($member->name),
                    'email' => $member->email,
                    'role' => config('app.roles')[$member->role],
                    'total_urls_count' => $member->short_urls_count,
                    'total_hits_count' => $member->short_url_hits_count
                ];
            });
            
            return view('members.index', compact('members'));

        } catch (\Throwable $th) {
            abort(500, $th->getMessage());
        }
        
    }

    public function store(MemberInviteRequest $request){
        if(!auth('web')->user()->is_admin){
            return response()->json(["success" => false, "message" => trans('cruds.global.error_message')], 400);
        }
        DB::beginTransaction();
        try{
            $password = Str::password(8);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($password),
                'role' => $request->role,
                'client_id' => $this->authUser->client_id,
                'email_verified_at' => now()
            ]);

            // Send invitation email
            Mail::to($user->email)->send(new MemberInvitationMail($user->name, $user->email, config('app.roles')[$user->role], $password));

            DB::commit();

            session()->flash('success', __('cruds.member.messages.stored'));

            return response()->json([
                "success" => true,
                "message" => trans('cruds.member.messages.stored')
            ]);
        } catch(\Throwable $th){
            DB::rollBack();
            return response()->json(["success" => false, "message" => trans('cruds.global.error_message')], 400);
        }
    }
}