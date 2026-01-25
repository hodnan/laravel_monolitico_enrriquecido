<?php

namespace App\Http\Controllers;

use App\Events\CountVelueEvent;
use App\Models\CountValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CountValueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return CountValue::get();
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
        $dados = $request->all();

         if($request->value){

            CountValue::create( $dados);
            try {
                //code...
             $eee=   broadcast(new CountVelueEvent());
             Log::info('CountValueEvent', [$eee]);

            } catch (\Throwable $th) {
                //throw $th;
            }
        }
  
    }

    

    /**
     * Display the specified resource.
     */
    public function show(CountValue $countValue)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CountValue $countValue)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CountValue $countValue)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CountValue $countValue)
    {
        //
    }
}
