<?php

namespace App\Http\Controllers;

use App\Models\Tuyen;
use App\Models\TuyenHour;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTuyenHourRequest;
use App\Http\Requests\UpdateTuyenHourRequest;

class TuyenHourController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
     * @param  \App\Http\Requests\StoreTuyenHourRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTuyenHourRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TuyenHour  $tuyenHour
     * @return \Illuminate\Http\Response
     */
    public function show(TuyenHour $tuyenHour)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TuyenHour  $tuyenHour
     * @return \Illuminate\Http\Response
     */
    public function edit(TuyenHour $tuyenHour)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTuyenHourRequest  $request
     * @param  \App\Models\TuyenHour  $tuyenHour
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTuyenHourRequest $request, TuyenHour $tuyenHour)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TuyenHour  $tuyenHour
     * @return \Illuminate\Http\Response
     */
    public function destroy(TuyenHour $tuyenHour)
    {
        //
    }

    public function ajaxGetAll( Request $request ){
        $from = $request->from_id;
        $to = $request->to_id;
        $tuyen = Tuyen::where('from', $from)
                        ->where('to', $to)
                        ->first();
        if(isset($tuyen)){
            $tuyen_id = 0;
            if($tuyen->parent == 0){
                $tuyen_id = $tuyen->id;
            }else{
                $tuyen_id = $tuyen->parent;
            }

            if($tuyen_id != 0){
                return TuyenHour::where('tuyen_id', $tuyen_id)
                                ->orderBy('hour')
                                ->get();
            }
            return null;
        }else{
            return null;
        }
    }
}
