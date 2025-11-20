<?php

namespace App\Http\Controllers\Bt;

use App\Models\Bt\Agent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AgentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $agents = Agent::get();

        return $agents;
    }

    public function active()
    {
        $agents = Agent::where('active', 1)->get();

        return $agents;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $this->validate($request, [
            'name' => '',
            'active' => ''
        ]);

        $agent = new Agent();
        $agent->name = $request->name;
        $agent->active = $request->active;

        if($agent->save()){
            return response()->json(['id' => $agent->id], 200);
        }else{
            return response()->json(['error' => 'Unable to save'], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Agent  $agent
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $agent = Agent::where('id', $id)->first();

        return response()->json($agent);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Agent  $agent
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => '',
            'active' => ''
        ]);

        $agent = Agent::where('id', $id)->first();

        $agent->name = $request->name;
        $agent->active = $request->active;

        if($agent->save()){
            return response()->json(['id' => $agent->id], 200);
        }else{
            return response()->json(['error' => 'Unable to save'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Agent  $agent
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $agent = Agent::where('id', $id)->first();
        
        return response()->json($agent->delete());
    }
}
