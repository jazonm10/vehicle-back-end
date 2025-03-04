<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Profile $profile)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Profile $profile)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Profile $profile)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profile $profile)
    {
        //
    }

    public function save_media (Request $request) {
        $find = Profile::find($request->input('id'));
        $media = $find->addMedia($request->file('file'))
        ->withCustomProperties(['type' => $request->input('type')])
        ->toMediaCollection('profile', 'profile');

        // $media->file_id = $request->input('file_id');
        // $media->private = $request->input('private');
        return $media->save();
    }

    public function save_media_base64 (Request $request) {
        $find = Profile::find($request->input('id'));
        return $find->addMediaFromBase64($request->input('file'))
        ->usingFileName($request->input('file_name').'.jpeg')
        ->withCustomProperties(['profile' => $request->input('custom_properties')])
        ->toMediaCollection('profile', 'profile');   
    }

    public function view_media (Profile $profile) {
        $find = Profile::find($profile->id);
        $find->getMedia('profile');
        return $find;
    }

    public function search_media (Profile $profile, Request $request)
    {
        $filter = $request->input('filter');
        $query = Media::where('model_type','App\Profile')
        ->where('model_id', $profile->id)
        ->whereRaw("name like '%" . $filter . "%'");
        if ($request->input('filter_date')) {
            $query->whereDate('created_at', $request->input('filter_date'));
        }
        return $query->orderBy('id', 'DESC')->get();
    }

    public function open_media (Profile $profile) {
        $media = Profile::find($profile->id);
        $media->getMedia('profile');
        if (sizeOf($media['media']) > 0) {
            return $media['media'][0];
        }
        return 0;
    }

    public function download(Media $mediaItem)
    {
        return response()->download($mediaItem->getPath(), $mediaItem->file_name);
    }

    public function delete_media($id, Request $request)
    {
        $file_id =  $request->input('file_id');
        return Profile::find($id)->deleteMedia($file_id);
    }

    public function file_link (Request $request) {
        $find = Profile::file($request->input('file_id'));
        return $find;
    }
}
