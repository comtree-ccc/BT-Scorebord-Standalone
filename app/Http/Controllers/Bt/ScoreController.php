<?php

namespace App\Http\Controllers\Bt;

use App\Models\Bt\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;

class ScoreController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $date = Carbon::now()->format('Y-m-d');
        $scores = Score::where('day', $date)
            ->with(['agent' => function ($query) {
                $query->where('active', 1);
            }])
            ->with(['product' => function ($query) {
                $query->where('active', 1);
            }])
        ->get();    
        $return = [];
        
        foreach($scores as $score){
            if(!isset($return[$score->agent_id]["totaal"])){
                $return[$score->agent_id]["totaal"] = 0;
            }
            $return[$score->agent_id][$score->product_id] = (integer)$score->score;
            $return[$score->agent_id]["totaal"] += (integer)$score->score;
            $return[$score->agent_id]['id'] = $score->agent_id;
        }

        uasort($return, function ($a, $b) { return $b['totaal'] - $a['totaal']; });
        
        return $return;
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
            'agent' => '',
            'product' => '',
            'datum' => '',
            'aantal' => '',
        ]);

        if(empty($request->datum)){
            $request->datum = Carbon::now()->format('Y-m-d');
        }

        $score = Score::where('agent_id', $request->agent)
            ->where('product_id', $request->product)
            ->where('day', $request->datum)
            ->firstOrNew();

        $score->agent_id = $request->agent;
        $score->product_id = $request->product;
        $score->day = $request->datum;
        $score->score = $request->aantal;

        if($score->save()){
            return response()->json(['id' => $score->id], 200);
        }else{
            return response()->json(['error' => 'Unable to save'], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Score  $score
     * @return \Illuminate\Http\Response
     */
    public function show(Score $score)
    {
        //
        return response()->json($score);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Score  $score
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $this->validate($request, [
            'agent' => '',
            'product' => '',
            'datum' => '',
            'aantal' => '',
        ]);

        if(empty($request->datum)){
            $request->datum = Carbon::now()->format('Y-m-d');
        }

        $score = Score::where('agent_id', $request->agent)
            ->where('product_id', $request->product)
            ->where('day', $request->datum)
            ->firstOrNew();

        $score->agent_id = $request->agent;
        $score->product_id = $request->product;
        $score->day = $request->datum;
        $score->score = $request->aantal;

        if($score->save()){
            return response()->json(['id' => $score->id], 200);
        }else{
            return response()->json(['error' => 'Unable to save'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Score  $score
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $score = Score::where('id', $id)->first();
        
        return response()->json($score->delete());
    }
}
