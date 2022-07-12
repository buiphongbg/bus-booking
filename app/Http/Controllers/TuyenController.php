<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Http\Requests\StoreTuyenRequest;
use App\Http\Requests\UpdateTuyenRequest;

class TuyenController extends Controller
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
     * @param  \App\Http\Requests\StoreTuyenRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTuyenRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Route  $tuyen
     * @return \Illuminate\Http\Response
     */
    public function show(Route $tuyen)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Route  $tuyen
     * @return \Illuminate\Http\Response
     */
    public function edit(Route $tuyen)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTuyenRequest  $request
     * @param  \App\Models\Route  $tuyen
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTuyenRequest $request, Route $tuyen)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Route  $tuyen
     * @return \Illuminate\Http\Response
     */
    public function destroy(Route $tuyen)
    {
        //
    }
}
