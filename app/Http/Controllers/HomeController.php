<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    private $authUser;

    public function __construct()
    {
        $this->authUser = auth('web')->user();
    }

    public function index(){
        if($this->authUser->is_super_admin){
            $clients = Client::withCount(['users', 'shortUrls', 'shortUrlHits'])->orderBy('id','desc')->take(5)->get()
            ->map(function($client){
                return (object) [
                    'name' => ucfirst($client->name),
                    'email' => $client->email,
                    'users_count' => $client->users_count,
                    'total_urls_count' => $client->short_urls_count,
                    'total_hits_count' => $client->short_url_hits_count,
                ];
            });

            $totalClientCount = Client::count();
        } else if($this->authUser->is_admin){
            $members = User::withCOunt(['shortUrls', 'shortUrlHits'])->where('client_id', $this->authUser->client_id)->where('created_by', $this->authUser->id)->orderBy('id','desc')->take(5)->get()
            ->map(function($member){
                return (object) [
                    'name' => ucfirst($member->name),
                    'email' => $member->email,
                    'role' => config('app.roles')[$member->role],
                    'total_urls_count' => $member->short_urls_count,
                    'total_hits_count' => $member->short_url_hits_count
                ];
            });

            $totalMemberCount = User::where('client_id', $this->authUser->client_id)->where('created_by', $this->authUser->id)->count();
        }

        $shortUrls = ShortUrl::withCount('shortUrlHits');
        if($this->authUser->is_super_admin){
            $shortUrls = $shortUrls->orderBy('id','desc');
        } else if($this->authUser->is_admin){
            $shortUrls = $shortUrls->where('client_id', $this->authUser->client_id)->orderBy('id','desc');
        } else if($this->authUser->is_member){
            $shortUrls = $shortUrls->where('user_id', $this->authUser->id)->orderBy('id','desc');
        }
        
        $countShortUrl = clone $shortUrls;

        $shortUrls = $shortUrls->take(5)->get()->map(function($shortUrl){
            $data = [
                'short_url' => route('redirect-url', $shortUrl->short_code),
                'original_url' => $shortUrl->original_url,
                'total_hits_count' => $shortUrl->short_url_hits_count,
                'created_at' => $shortUrl->created_at->format("d M 'Y"),
            ];

            if($this->authUser->is_super_admin){
                $data['client_name'] = ucfirst($shortUrl->client?->name ?? '');
            } else if($this->authUser->is_admin){
                $data['user_name'] = ucfirst($shortUrl->user?->name ?? '');
            }
            return (object) $data;
        });

        $data = [
            'totalShortUrlCount' => $countShortUrl->count() ?? 0,
            'totalClientCount' => $totalClientCount ?? 0,
            'totalMemberCount' => $totalMemberCount ?? 0,
            'clients' => $clients ?? null,
            'members' => $members ?? null,
            'shortUrls' => $shortUrls,
        ];
        return view('dashboard', $data);
    }

    public function logout(){
        Auth::guard('web')->logout();
        return redirect('/login');
    }
}