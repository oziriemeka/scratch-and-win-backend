<?php

namespace App\Http\Controllers;

use App\Http\Requests\GameScoreRequest;
use App\Http\Resources\GameScoreResource;
use App\Http\Resources\GameSessionResource;
use App\Models\GameScore;
use App\Models\GameSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response as HTTP_RESPONSE;


class GameController extends Controller
{


    private const SESSION_DURATION_TIME = 300;
    private const SESSION_NOT_FOUND = "Sorry session not found";

    public function startGame(): JsonResponse
    {
        $session_expiration =  now()->addSeconds(self::SESSION_DURATION_TIME);
        $gameHash = Str::uuid()->toString();

        $session = new GameSession();
        $session->hash = $gameHash;
        $session->expires_at = $session_expiration;
        $session->user_id = auth()->user()->id;
        $session->save();

        return response()->json(new GameSessionResource($session), HTTP_RESPONSE::HTTP_OK);

    }

    public function saveScore(GameScoreRequest $request, String $id): JsonResponse
    {
        $request = $request->validated();
        $gameSession = GameSession::where('hash', $id)->first();

        if(!$gameSession){
            return response()->json(["message" => self::SESSION_NOT_FOUND ], HTTP_RESPONSE::HTTP_NOT_FOUND );
        }

        $data = new GameScore();
        $data->game_session_id = $gameSession->id;
        $data->kind = $request['kind'];
        $data->played_at = $request['timestamp'];
        $data->save();
        return response()->json([], HTTP_RESPONSE::HTTP_OK);
    }

    public function getScore(String $id)
    {
        $gameSession = GameSession::where('hash', $id)->first();

        if(!$gameSession){
            return response()->json(["message" => self::SESSION_NOT_FOUND ], HTTP_RESPONSE::HTTP_NOT_FOUND);
        }

        $scores = GameScore::where('game_session_id', $gameSession->id)->orderBy("created_at", "desc")->get();
        return response()->json([
            'data' => GameScoreResource::collection($scores),
        ], HTTP_RESPONSE::HTTP_OK);

    }
}
