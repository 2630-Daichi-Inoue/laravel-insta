<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Block;
use Illuminate\Support\Facades\Auth;

class BlockController extends Controller
{
    private $block;

    public function __construct(Block $block)
    {
        $this->block = $block;
    }

    # block
    public function store($user_id)
    {
        $this->block->blocker_id = Auth::user()->id; // who made the action to block
        $this->block->blocking_id = $user_id;
        $this->block->save();

        return back();
    }

    # unblock
    public function destroy($user_id)
    {
        $this->block->where('blocker_id', Auth::user()->id)
                     ->where('blocking_id', $user_id)
                     ->delete();

        return back();
    }
}
