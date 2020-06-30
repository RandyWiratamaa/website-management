<?php

namespace App\Http\Controllers;

use App\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $settings = Setting::orderBy('id', 'ASC')->get();
        return view ('admin.setting.index', compact('settings'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Setting $setting)
    {
        return view('admin.setting.edit', compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Setting $setting)
    {

      $this->validate($request, [
          'name'    => 'required',
          'alamat'  => 'required',
          'telp'    => 'required',
          // 'images'  => 'required'
      ],
          [
              'name.required'     => 'Masukkan Nama Instansi',
              'alamat.required'   => 'Masukkan Alamat',
              'telp.required'     => 'Masukkan Telepon',
              // 'images.*'          => 'image|mimes:jpeg,jpg,png|max:2048',
          ]);

      // $data[] = $request->images;

      $setting->name = $request->name;
      $setting->alamat = $request->alamat;
      $setting->telp = $request->telp;
      // $setting->images = json_encode($data);
      $setting->save();

      Session::flash('message', 'Setting updated successfully');
      return redirect()->route('settings.index');
      // $this->validate($request, [
      //     'name'    => 'required',
      //     'images'  => 'required',
      //     'alamat'  => 'required',
      //     'telp'    => 'required',
      // ],
      //     [
      //         'alamat.required' => 'Masukan Alamat',
      //         'name.required'   => 'Masukan Nama Instansi',
      //         'telp.required'   => 'Masukkan No Telp',
      //         'images.*'        => 'image|mimes:jpeg,png,jpg|max:2048'
      //     ]);
      //
      // // foreach($request->file('images') as $image) {
      // //   //get file name with ext
      // //   $fileNameWithExt = $image->getClientOriginalName();
      // //   //get just file name
      // //   $fileName = pathinfo($fileNameWithExt, PATHINFO_FILENAME);
      // //   //get just file ext
      // //   $fileExt = $image->getClientOriginalExtension();
      // //
      // //   $fileNameToStore = $fileName . '_' . time() . '.' . $fileExt;
      // //
      // //   $image->storeAs('public/galleries', $fileNameToStore);
      // //   $data[] = $fileNameToStore;
      // // }
      //
      // $setting = new Setting();
      // $setting->name = $request->name;
      // $setting->alamat = $request->alamat;
      // $setting->telp = $request->telp;
      // // $setting->images = json_encode($data);
      // $setting->save();
      //
      // Session::flash('message', 'Setting has been Updated');
      // return redirect()->route('settings.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
