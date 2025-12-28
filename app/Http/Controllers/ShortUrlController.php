<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShortUrlRequest;
use App\Models\ShortUrl;
use App\Models\ShorturlHit;
use Illuminate\Support\Facades\DB;

class ShortUrlController extends Controller
{

    private $authUser;

    public function __construct()
    {
        $this->authUser = auth('web')->user();
    }

    public function index(){
        try {
            $shortUrls = ShortUrl::withCount('shortUrlHits');
            if($this->authUser->is_super_admin){
                $shortUrls = $shortUrls->orderBy('id','desc');
            } else if($this->authUser->is_admin){
                $shortUrls = $shortUrls->where('client_id', $this->authUser->client_id)->orderBy('id','desc');
            } else if($this->authUser->is_member){
                $shortUrls = $shortUrls->where('user_id', $this->authUser->id)->orderBy('id','desc');
            }
            // dd($shortUrls->get());
            $shortUrls = $shortUrls->paginate(10)->through(function($shortUrl){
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
            
            return view('short-urls.index', compact('shortUrls'));

        } catch (\Throwable $th) {
            abort(500, $th->getMessage());
        }
        
    }

    public function store(ShortUrlRequest $request){
        DB::beginTransaction();
        try{
            ShortUrl::create([
                'original_url' => $request->original_url
            ]);

            DB::commit();

            session()->flash('success', __('cruds.short_url.messages.stored'));

            return response()->json([
                "success" => true,
                "message" => trans('cruds.short_url.messages.stored')
            ]);
        } catch(\Throwable $th){
            DB::rollBack();
            return response()->json(["success" => false, "message" => trans('cruds.global.error_message')], 400);
        }
    }

    public function redirectUrl($shortCode){
        DB::beginTransaction();
        try {
            $shortUrl = ShortUrl::where('short_code', $shortCode)->firstOrFail();

            ShorturlHit::create([
                'short_url_id' => $shortUrl->id,
                'client_id' => $shortUrl->client_id,
                'user_id' => $shortUrl->user_id,
                'ip_address' => request()->ip(),
            ]);

            DB::commit();
            
            return redirect()->away($shortUrl->original_url);
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
             abort(500, $th->getMessage());
        }
    }
}